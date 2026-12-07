@extends('layouts.site', [
    'title' => $project['title'].' | VBS Infraestructura y Diseño',
    'description' => $project['description'],
    'canonical' => route('projects.show', request()->route('slug')),
    'socialImage' => $project['cover_photo']['url'],
])

@section('content')
@include('partials.page-intro', [
    'kicker' => $categoryName,
    'heading' => $project['title'],
    'lead' => $project['description'],
    'cover' => $project['cover_photo']['url'],
    'mobileCover' => $project['cover_photo']['small'],
    'backLink' => $backToCatalog,
    'backLabel' => 'Volver al portafolio',
])
<section class="wrap project-detail">
    @if ($project['location'] || $project['year'])
        <p class="eyebrow mb-5">{{ implode(' · ', array_filter([$project['location'], $project['year']])) }}</p>
    @endif
    @if ($project['before_photo'])
    <div class="comparison" x-data="comparison" x-cloak>
        <h2>Antes <em>y después</em></h2>
        <div class="comparison-image" :style="{ '--before': position + '%' }">
            <img src="{{ $project['cover_photo']['url'] }}" alt="{{ $project['cover_photo']['alt'] }}" width="740" height="393" loading="lazy">
            <img class="comparison-before" src="{{ $project['before_photo']['url'] }}" alt="{{ $project['before_photo']['alt'] }}" width="740" height="393" loading="lazy">
            <span class="comparison-rule" aria-hidden="true"></span>
            <span class="image-label label-before" aria-hidden="true">Antes</span>
            <span class="image-label label-after" aria-hidden="true">Después</span>
        </div>
        <label class="sr-only" for="comparison-position">Proporción visible del antes</label>
        <div class="comparison-control">
            <span>Después</span>
            <input type="range" id="comparison-position" min="0" max="100" value="50" x-model.number="position" :aria-valuetext="position + '% del antes visible'">
            <span>Antes</span>
        </div>
    </div>
    @endif
    <h2>Galería del <em>proyecto</em></h2>
    <div class="static-gallery grid gap-6 sm:grid-cols-2">
        @foreach ($project['gallery'] as $photo)
            <figure>
                <a href="{{ $photo['url'] }}" aria-label="Ver en tamaño completo: {{ $photo['alt'] }}">
                    <img src="{{ $photo['small'] }}" alt="{{ $photo['alt'] }}" loading="lazy" width="740" height="393">
                </a>
                @isset($photo['label']) <figcaption>{{ $photo['label'] }}</figcaption> @endisset
            </figure>
        @endforeach
    </div>
    <div class="project-quote">
        <h2>¿Tienes una idea en mente?</h2>
        <a class="button button-accent" href="{{ route('home') }}#cotizacion">Cotizar mi proyecto</a>
    </div>
    @if ($previous || $next)
        <nav class="project-neighbors" aria-label="Otros proyectos">
            @if ($previous)
                <a class="text-link" href="{{ route('projects.show', ['slug' => $previous, ...$query]) }}">Proyecto anterior</a>
            @endif
            @if ($next)
                <a class="text-link" href="{{ route('projects.show', ['slug' => $next, ...$query]) }}">Proyecto siguiente</a>
            @endif
        </nav>
    @endif
</section>
@endsection
