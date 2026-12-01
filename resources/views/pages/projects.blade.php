@extends('layouts.site', [
    'title' => ($category ? $categories[$category].' | ' : '').'Portafolio | VBS Infraestructura y Diseño',
    'description' => 'Explora las remodelaciones de VBS en Bucaramanga. Conoce las galerías y compara cómo eran los espacios antes de la obra.',
])

@section('content')
@include('partials.page-intro', [
    'kicker' => 'Portafolio',
    'heading' => 'Espacios',
    'emphasis' => 'transformados.',
    'lead' => 'Explora los proyectos de VBS y compara cómo eran los espacios antes de la obra.',
    'cover' => asset('images/hero-exteriores.webp'),
    'mobileCover' => asset('images/hero-exteriores-movil.webp'),
    'coverCredit' => 'Visualización conceptual',
])
<section class="section catalog" aria-label="Proyectos publicados">
    <div class="wrap">
        <div class="catalog-toolbar">
            @include('partials.filters', ['filterRoute' => 'projects.index'])
            @if ($projects->total())
                <p>Mostrando {{ $projects->firstItem() }}@if ($projects->firstItem() !== $projects->lastItem())–{{ $projects->lastItem() }}@endif de {{ $projects->total() }} {{ $projects->total() === 1 ? 'proyecto' : 'proyectos' }}</p>
            @endif
        </div>
        <div class="grid gap-x-8 gap-y-10 sm:grid-cols-2">
            @forelse ($projects as $slug => $project)
                @include('partials.project-card', ['query' => array_filter(['categoria' => $category, 'pagina' => $projects->currentPage() > 1 ? $projects->currentPage() : null])])
            @empty
                <p class="empty-state">No hay proyectos publicados en esta categoría.</p>
            @endforelse
        </div>
        {{ $projects->onEachSide(1)->links('partials.pagination') }}
    </div>
</section>
@endsection
