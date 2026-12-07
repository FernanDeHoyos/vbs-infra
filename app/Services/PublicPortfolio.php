<?php

namespace App\Services;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Pagination\LengthAwarePaginator;

class PublicPortfolio
{
    private ?array $publishedProjects = null;

    public function published(): array
    {
        return $this->publishedProjects ??= config('cms.enabled')
            ? Project::with('category')->where('published', true)->orderBy('id')->get()
                ->mapWithKeys(fn (Project $project) => [$project->slug => $this->present($project)])->all()
            : array_map($this->presentInitial(...), array_filter(
                config('vbs.projects'), fn (array $project) => $project['published']
            ));
    }

    public function categories(): array
    {
        return config('cms.enabled')
            ? ProjectCategory::orderBy('id')->pluck('name', 'slug')->all()
            : config('vbs.categories');
    }

    public function featured(): ?array
    {
        return collect($this->published())->firstWhere('featured', true);
    }

    public function projectsIn(?string $category): array
    {
        $projects = $this->published();

        return $category === null
            ? $projects
            : array_filter($projects, fn (array $project) => $project['category'] === $category);
    }

    public function paginate(?string $category, int $page): LengthAwarePaginator
    {
        $projects = $this->projectsIn($category);
        $perPage = 2;

        return new LengthAwarePaginator(
            array_slice($projects, ($page - 1) * $perPage, $perPage, preserve_keys: true),
            count($projects),
            $perPage,
            $page,
            [
                'path' => route('projects.index'),
                'pageName' => 'pagina',
                'query' => $category === null ? [] : ['categoria' => $category],
            ],
        );
    }

    private function present(Project $project): array
    {
        $after = $this->photo($project, $project->cover, $project->legacy_cover, $project->cover_alt ?: $project->title);
        $before = $project->show_comparison
            ? $this->photo($project, $project->before, $project->legacy_before, $project->before_alt ?: 'Antes de '.$project->title)
            : null;

        return [
            'title' => $project->title,
            'category' => $project->category->slug,
            'category_name' => $project->category->name,
            'description' => $project->description,
            'location' => $project->location,
            'year' => $project->year,
            'featured' => $project->featured,
            'before' => $before ? $project->legacy_before : null,
            'after' => $project->legacy_cover,
            'before_photo' => $before,
            'cover_photo' => $after,
            'gallery' => [
                ...array_filter([
                    $before ? $before + ['label' => 'Antes'] : null,
                    $after ? $after + ['label' => $before ? 'Después' : 'Portada'] : null,
                ]),
                ...array_map(fn (string $file) => $this->photo($project, $file, null, $project->title),
                    $project->gallery ?? []),
            ],
        ];
    }

    private function presentInitial(array $project): array
    {
        $before = $this->legacyPhoto($project['before'], $project['before_alt']);
        $after = $this->legacyPhoto($project['after'], $project['after_alt']);

        return $project + [
            'category_name' => config('vbs.categories')[$project['category']],
            'location' => null,
            'year' => null,
            'featured' => $project['after'] === 'patio-despues',
            'before_photo' => $before,
            'cover_photo' => $after,
            'gallery' => [$before + ['label' => 'Antes'], $after + ['label' => 'Después']],
        ];
    }

    private function photo(Project $project, ?string $file, ?string $legacy, string $alt): ?array
    {
        if ($file === null) {
            return $legacy === null ? null : $this->legacyPhoto($legacy, $alt);
        }

        $parameters = ['slug' => $project->slug, 'image' => pathinfo($file, PATHINFO_FILENAME)];

        return [
            'url' => route('cms.project-image', $parameters + ['size' => 'large']),
            'small' => route('cms.project-image', $parameters + ['size' => 'small']),
            'alt' => $alt,
        ];
    }

    private function legacyPhoto(string $asset, string $alt): array
    {
        return ['url' => route('media', $asset), 'small' => route('media', $asset), 'alt' => $alt];
    }
}
