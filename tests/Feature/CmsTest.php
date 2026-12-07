<?php

namespace Tests\Feature;

use App\Filament\Pages\EditorProfile;
use App\Filament\Resources\Pages\ManageEditors;
use App\Filament\Resources\Pages\ManageProjects;
use App\Filament\Resources\Pages\ManageSlides;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Slide;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\Login;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Symfony\Component\Console\Tester\CommandTester;
use Tests\TestCase;

class CmsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function createApplication(): Application
    {
        $variables = ['VBS_CMS_ENABLED' => 'true', 'DB_CONNECTION' => 'sqlite', 'DB_DATABASE' => ':memory:'];
        $server = array_intersect_key($_SERVER, $variables);
        $environment = array_intersect_key($_ENV, $variables);

        $_SERVER = array_replace($_SERVER, $variables);
        $_ENV = array_replace($_ENV, $variables);

        try {
            return parent::createApplication();
        } finally {
            $_SERVER = array_replace(array_diff_key($_SERVER, $variables), $server);
            $_ENV = array_replace(array_diff_key($_ENV, $variables), $environment);
        }
    }

    public function test_the_panel_requires_an_approved_editor(): void
    {
        $this->get('/admin/proyectos')->assertRedirect('/admin/login');
        $this->get('/admin/login')->assertOk();
        $this->get('/admin/register')->assertNotFound();
        $this->actingAs(User::factory()->create())->get('/admin/proyectos')->assertForbidden();

        $this->actingAs($this->editor());
        $this->get('/admin/proyectos')->assertOk();
        $this->get('/admin/carrusel')->assertOk();
        $this->get('/admin/categorias')->assertOk();
        $this->get('/admin/equipo')->assertForbidden();
    }

    public function test_the_cli_generates_temporary_credentials_for_new_accounts(): void
    {
        $command = Artisan::all()['cms:editor'];
        $adminParameters = ['email' => 'Admin@example.com', '--owner' => true, '--generate-password' => true];
        $editorParameters = ['email' => 'editor@example.com', '--generate-password' => true];

        foreach ([
            [$adminParameters, 'Administrador VBS', true],
            [$editorParameters, 'Editor VBS', false],
        ] as [$parameters, $name, $isOwner]) {
            $tester = new CommandTester($command);
            $tester->setInputs([$name]);
            self::assertSame(0, $tester->execute($parameters));
            self::assertSame(1, preg_match('/Contraseña temporal: ([a-zA-Z0-9]{24})/', $tester->getDisplay(), $parts));
            $user = User::where('email', strtolower($parameters['email']))->firstOrFail();
            self::assertSame($name, $user->name);
            self::assertTrue($user->is_editor);
            self::assertSame($isOwner, $user->is_cms_owner);
            self::assertTrue(Hash::check($parts[1], $user->password));
            self::assertTrue($user->temporary_password_expires_at->isFuture());
        }

        $user = User::where('email', 'editor@example.com')->firstOrFail();
        $hash = $user->password;
        $tester = new CommandTester($command);
        self::assertSame(1, $tester->execute($editorParameters + ['--owner' => true]));
        $user->refresh();
        self::assertSame($hash, $user->password);
        self::assertFalse($user->is_cms_owner);

        $tester = new CommandTester($command);
        self::assertSame(0, $tester->execute($editorParameters + ['--reset-password' => true]));
        self::assertNotSame($hash, $user->fresh()->password);
    }

    public function test_owner_can_create_an_editor_and_recover_their_account_without_email(): void
    {
        $owner = User::factory()->create(['is_editor' => true, 'is_cms_owner' => true]);
        $temporary = 'aT6vsQ9GFn71Rc0Jbz3E';
        $this->actingAs($owner);
        $this->get('/admin')->assertOk()->assertSeeText('Gestiona tu sitio');
        $this->get('/admin/equipo')->assertOk();

        Livewire::test(ManageEditors::class)
            ->callAction(TestAction::make('create')->table(), data: [
                'name' => 'Editor de prueba',
                'email' => 'Editor@example.com',
                'temporary_password' => $temporary,
            ])
            ->assertHasNoFormErrors();

        $editor = User::where('email', 'editor@example.com')->firstOrFail();
        self::assertTrue(Hash::check($temporary, $editor->password));
        self::assertTrue($editor->temporary_password_expires_at->isFuture());
        self::assertFalse($editor->is_cms_owner);

        auth()->logout();
        session()->invalidate();
        Livewire::test(Login::class)->fillForm([
            'email' => $editor->email,
            'password' => $temporary,
        ])->call('authenticate')->assertHasNoFormErrors();
        $this->assertAuthenticatedAs($editor);
        $this->get('/admin')->assertRedirect('/admin/profile');
        $this->get('/admin/proyectos')->assertForbidden();
        $this->get('/admin/profile')->assertOk()->assertSeeText('Usa la clave temporal');

        Livewire::test(EditorProfile::class)->fillForm([
            'password' => 'Otra clave estable 123',
            'passwordConfirmation' => 'Otra clave estable 123',
            'currentPassword' => $temporary,
        ])->call('save')->assertHasNoFormErrors()->assertRedirect('/admin/login');

        $editor->refresh();
        self::assertNull($editor->temporary_password_expires_at);
        self::assertTrue(Hash::check('Otra clave estable 123', $editor->password));
        $this->assertGuest();
        Livewire::test(Login::class)->fillForm([
            'email' => $editor->email,
            'password' => 'Otra clave estable 123',
        ])->call('authenticate')->assertHasNoFormErrors();
        $this->get('/admin/proyectos')->assertOk();

        auth()->logout();
        session()->invalidate();
        $this->actingAs($owner);
        $oldToken = $editor->getRememberToken();
        $recovery = '5BsC3tQmH0U4vEe2kfL9';
        Livewire::test(ManageEditors::class)
            ->callAction(TestAction::make('resetPassword')->table($editor), data: ['temporary_password' => $recovery])
            ->assertHasNoFormErrors();

        $editor->refresh();
        self::assertTrue(Hash::check($recovery, $editor->password));
        self::assertNotSame($oldToken, $editor->getRememberToken());
        self::assertTrue($editor->temporary_password_expires_at->isFuture());

        auth()->logout();
        session()->invalidate();
        $this->travel(25)->hours();
        Livewire::test(Login::class)->fillForm([
            'email' => $editor->email,
            'password' => $recovery,
        ])->call('authenticate')->assertHasFormErrors(['email']);
        $this->assertGuest();
    }

    public function test_an_editor_can_upload_and_publish_a_project(): void
    {
        Storage::fake('cms');
        $category = ProjectCategory::where('slug', 'exteriores')->firstOrFail();
        $this->actingAs($this->editor());

        Livewire::test(ManageProjects::class)
            ->callAction(TestAction::make('create')->table(), data: [
                'title' => 'Terraza renovada',
                'slug' => 'terraza-renovada',
                'description' => 'Remodelación exterior con una nueva cubierta.',
                'project_category_id' => $category->id,
                'cover' => UploadedFile::fake()->image('proyecto.jpg', 930, 620),
                'gallery' => [UploadedFile::fake()->image('detalle.png', 1120, 630)],
                'published' => true,
                'featured' => true,
            ])
            ->assertHasNoFormErrors();

        $project = Project::where('slug', 'terraza-renovada')->firstOrFail();
        $disk = Storage::disk('cms');
        $disk->assertExists('small/'.$project->cover);
        $disk->assertExists('large/'.$project->cover);
        $disk->assertExists('small/'.$project->gallery[0]);
        self::assertSame(720, getimagesize($disk->path('small/'.$project->cover))[0]);

        Livewire::test(ManageProjects::class)
            ->callAction(TestAction::make('edit')->table($project), data: ['description' => 'Actualización de la ficha.'])
            ->assertHasNoFormErrors();

        self::assertSame($project->cover, $project->fresh()->cover);
        self::assertSame($project->gallery, $project->fresh()->gallery);

        auth()->logout();
        $cover = route('cms.project-image', [
            'slug' => $project->slug, 'image' => pathinfo($project->cover, PATHINFO_FILENAME), 'size' => 'small',
        ]);

        $this->get('/')->assertOk()->assertSeeText($project->title);
        $this->get('/proyectos/'.$project->slug)->assertOk()->assertSee($cover)
            ->assertSeeText('Actualización de la ficha.')->assertDontSeeText('Antes y después');
        $this->get('/sitemap.xml')->assertSee($project->slug);
        $this->get($cover)->assertOk()->assertHeader('Content-Type', 'image/webp')->assertHeaderMissing('Set-Cookie');

        $project->update(['published' => false]);
        $this->get($cover)->assertNotFound();
        $this->get('/proyectos/'.$project->slug)->assertNotFound();
        $this->get('/sitemap.xml')->assertDontSee($project->slug);
    }

    public function test_carousel_order_and_visibility_are_read_from_the_panel_data(): void
    {
        Storage::fake('cms');
        $editor = $this->editor();
        $this->actingAs($editor);

        Livewire::test(ManageSlides::class)
            ->callAction(TestAction::make('create')->table(), data: [
                'caption' => 'Vista nueva',
                'lead' => 'Un proyecto puesto en marcha',
                'alt' => 'Fachada de un nuevo proyecto',
                'image' => UploadedFile::fake()->image('portada.jpg', 1200, 750),
                'published' => true,
            ])
            ->assertHasNoFormErrors();

        $slide = Slide::where('caption', 'Vista nueva')->firstOrFail();
        $order = Slide::orderBy('position')->pluck('id')->all();
        Livewire::test(ManageSlides::class)->call('reorderTable', [$slide->id, ...array_diff($order, [$slide->id])]);

        $image = pathinfo($slide->image, PATHINFO_FILENAME);
        $preview = route('cms.preview', ['image' => $image, 'size' => 'small']);
        $this->get($preview)->assertOk();
        auth()->logout();

        $public = route('cms.slide-image', ['slide' => $slide->id, 'image' => $image, 'size' => 'large']);
        $this->get('/')->assertOk()->assertSeeInOrder(['Un proyecto puesto en marcha', 'Espacios que']);
        $this->get($public)->assertOk();
        $this->get($preview)->assertNotFound();

        $slide->update(['published' => false]);
        $this->get('/')->assertOk()->assertDontSee('Un proyecto puesto en marcha');
        $this->get($public)->assertNotFound();

        Slide::query()->update(['published' => false]);
        $this->get('/')->assertOk()->assertDontSee('hero-arquitectura');
        $this->get('/proyectos/remodelacion-de-cocina')->assertOk()->assertSeeText('Galería del proyecto');
    }

    private function editor(): User
    {
        return User::factory()->create(['is_editor' => true]);
    }
}
