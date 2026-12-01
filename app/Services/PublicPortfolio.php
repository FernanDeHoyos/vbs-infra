<?php

namespace App\Services;

use Illuminate\Pagination\LengthAwarePaginator;

class PublicPortfolio
{
    public function published(): array
    {
        return array_filter(config('vbs.projects'), fn (array $project) => $project['published']);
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
}
