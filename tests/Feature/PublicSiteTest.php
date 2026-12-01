<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_catalog_pagination_and_project_back_link_preserve_the_filter(): void
    {
        $project = config('vbs.projects.renovacion-de-cubierta');
        $project['title'] = 'Ampliación de terraza';
        config(['vbs.projects.ampliacion-de-terraza' => $project]);

        $secondPage = route('projects.index', ['categoria' => 'exteriores', 'pagina' => 2]);
        $this->get('/proyectos?categoria=exteriores')
            ->assertOk()
            ->assertSee('Mostrando 1–2 de 3 proyectos')
            ->assertSee($secondPage)
            ->assertDontSee('Ampliación de terraza');

        $this->get($secondPage)
            ->assertOk()
            ->assertSee('Mostrando 3 de 3 proyectos')
            ->assertSee('Ampliación de terraza')
            ->assertDontSee('Renovación de patio');

        $this->get('/proyectos/ampliacion-de-terraza?categoria=exteriores&pagina=2')
            ->assertOk()
            ->assertSee($secondPage)
            ->assertSee('Proyecto anterior');

        $this->get('/proyectos?pagina=99')->assertNotFound();
        $this->get('/admin')->assertNotFound();
    }

    public function test_portfolio_only_shows_published_projects_in_the_selected_category(): void
    {
        config(['vbs.projects.renovacion-de-cubierta.published' => false]);

        $this->get('/?categoria=exteriores')
            ->assertOk()
            ->assertSee('Renovación de patio')
            ->assertDontSee(route('projects.show', 'remodelacion-de-cocina'))
            ->assertDontSee('Renovación de cubierta');

        $this->get('/proyectos/remodelacion-de-cocina')->assertOk()->assertSeeText('Galería del proyecto');
        $this->get('/proyectos/renovacion-de-cubierta')->assertNotFound();
        $this->get('/media/cubierta-antes.webp')->assertNotFound();
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('renovacion-de-cubierta');
    }

    public function test_invalid_quote_returns_to_the_form_with_errors(): void
    {
        $this->post('/cotizacion', ['email' => ['incorrecto'], 'description' => 'Hola'])
            ->assertRedirect(route('home').'#cotizacion')
            ->assertSessionHasErrorsIn('quote', ['name', 'email', 'service', 'description', 'consent']);
    }

    public function test_smtp_failure_preserves_the_form_and_does_not_confirm_success(): void
    {
        config(['vbs.quote.recipient' => 'vbs@example.com']);
        Mail::shouldReceive('mailer')->with('smtp')->once()->andReturnSelf();
        Mail::shouldReceive('raw')->once()->andThrow(new TransportException('SMTP unavailable'));

        $this->post('/cotizacion', $this->quote())
            ->assertRedirect(route('home').'#cotizacion')
            ->assertSessionHas('quote_error')
            ->assertSessionHasInput('name', 'Ana')
            ->assertSessionMissing('quote_success');
    }

    public function test_quote_confirmation_follows_a_successful_transport(): void
    {
        config(['vbs.quote.recipient' => 'vbs@example.com', 'vbs.quote.mailer' => 'array']);

        $this->post('/cotizacion', $this->quote())
            ->assertRedirect(route('home').'#cotizacion')
            ->assertSessionHas('quote_success');

        $message = Mail::mailer('array')->getSymfonyTransport()->messages()->sole()->getOriginalMessage();
        $this->assertSame('vbs@example.com', $message->getTo()[0]->getAddress());
        $this->assertSame('ana@example.com', $message->getReplyTo()[0]->getAddress());
    }

    private function quote(): array
    {
        return [
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'service' => 'Arquitectura',
            'description' => 'Busco renovar una vivienda.',
            'consent' => '1',
        ];
    }
}
