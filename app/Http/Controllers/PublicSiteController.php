<?php

namespace App\Http\Controllers;

use App\Models\Slide;
use App\Services\PublicPortfolio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicSiteController extends Controller
{
    public function home(Request $request, PublicPortfolio $portfolio)
    {
        $categories = $portfolio->categories();
        $category = $this->category($request, $categories);
        $projects = $portfolio->projectsIn($category);
        $slides = $this->slides();

        if (config('cms.enabled')) {
            $projects = array_filter($projects, fn (array $project) => $project['featured'])
                + array_filter($projects, fn (array $project) => ! $project['featured']);
        }

        return view('pages.home', [
            'projects' => array_slice($projects, 0, 3, preserve_keys: true),
            'categories' => $categories,
            'category' => $category,
            'slides' => $slides,
            'services' => config('vbs-content.services'),
            'contact' => config('vbs-content.contact'),
            'featuredProject' => $portfolio->featured(),
        ]);
    }

    public function projects(Request $request, PublicPortfolio $portfolio)
    {
        $categories = $portfolio->categories();
        $category = $this->category($request, $categories);
        $page = $this->page($request);
        $projects = $portfolio->paginate($category, $page);
        abort_if($page > $projects->lastPage(), 404);

        return view('pages.projects', [
            'projects' => $projects,
            'categories' => $categories,
            'category' => $category,
            'canonical' => route('projects.index', $this->catalogQuery($category, $page)),
        ]);
    }

    public function project(Request $request, string $slug, PublicPortfolio $portfolio)
    {
        $published = $portfolio->published();
        $project = $published[$slug] ?? abort(404);
        $category = $this->category($request, $portfolio->categories());
        $neighbors = $portfolio->projectsIn($category);

        if (! isset($neighbors[$slug])) {
            $category = null;
            $neighbors = $published;
        }

        $slugs = array_keys($neighbors);
        $position = array_search($slug, $slugs, true);
        $backPage = min($this->page($request), $portfolio->paginate($category, 1)->lastPage());

        return view('pages.project', [
            'project' => $project,
            'categoryName' => $project['category_name'],
            'backToCatalog' => route('projects.index', $this->catalogQuery($category, $backPage)),
            'previous' => $slugs[$position - 1] ?? null,
            'next' => $slugs[$position + 1] ?? null,
            'query' => $this->catalogQuery($category, $backPage),
        ]);
    }

    public function sitemap(PublicPortfolio $portfolio)
    {
        $urls = [route('home'), route('projects.index')];

        foreach (array_keys($portfolio->published()) as $slug) {
            $urls[] = route('projects.show', $slug);
        }

        return response()->view('pages.sitemap', compact('urls'), 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function media(string $name, PublicPortfolio $portfolio)
    {
        $projects = $portfolio->published();
        $images = [
            'logo',
            'fachada-portada',
            ...array_column($projects, 'before'),
            ...array_column($projects, 'after'),
        ];

        abort_unless(in_array($name, $images, true), 404);

        $disk = Storage::disk('public');
        $path = "mvp/{$name}.webp";

        abort_unless($disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => 'image/webp',
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function category(Request $request, array $categories): ?string
    {
        $value = $request->query('categoria');

        return is_string($value) && isset($categories[$value]) ? $value : null;
    }

    private function slides(): array
    {
        if (! config('cms.enabled')) {
            return array_map(fn (array $slide) => $slide + [
                'url' => asset('images/'.$slide['image'].'.webp'),
                'mobile' => asset('images/'.$slide['image'].'-movil.webp'),
                'concept' => true,
            ], config('vbs.slides'));
        }

        return Slide::where('published', true)->orderBy('position')->orderBy('id')->get()->map(function (Slide $slide) {
            if ($slide->image) {
                $parameters = ['slide' => $slide->id, 'image' => pathinfo($slide->image, PATHINFO_FILENAME)];
                $url = route('cms.slide-image', $parameters + ['size' => 'large']);
                $mobile = route('cms.slide-image', $parameters + ['size' => 'small']);
            } else {
                $url = asset('images/'.$slide->legacy_image.'.webp');
                $mobile = asset('images/'.$slide->legacy_image.'-movil.webp');
            }

            return $slide->toArray() + ['url' => $url, 'mobile' => $mobile, 'concept' => (bool) $slide->legacy_image];
        })->all();
    }

    private function page(Request $request): int
    {
        $value = $request->query('pagina');

        return filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => intdiv(PHP_INT_MAX, 2)]]) ?: 1;
    }

    private function catalogQuery(?string $category, int $page): array
    {
        return array_filter([
            'categoria' => $category,
            'pagina' => $page > 1 ? $page : null,
        ]);
    }
}
