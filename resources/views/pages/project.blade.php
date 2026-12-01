@extends('layouts.site', [
    'title' => $project['title'].' | VBS Infraestructura y Diseño',
    'description' => $project['description'],
    'canonical' => route('projects.show', request()->route('slug')),
    'socialImage' => route('media', $project['after']),
])

@section('content')
@include('partials.page-intro', [
    'kicker' => $categoryName,
    'heading' => $project['title'],
    'lead' => $project['description'],
    'cover' => route('media', $project['after']),
    'backLink' => $backToCatalog,
    'backLabel' => 'Volver al portafolio',
])
<section class="wrap project-detail">
    <div class="comparison" x-data="comparison" x-cloak>
        <h2>Antes <em>y después</em></h2>
        <div class="comparison-image" :style="{ '--before': position + '%' }">
            <img src="{{ route('media', $project['after']) }}" alt="{{ $project['after_alt'] }}" width="740" height="393">
            <img class="comparison-before" src="{{ route('media', $project['before']) }}" alt="{{ $project['before_alt'] }}" width="740" height="393">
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
    <h2>Galería del <em>proyecto</em></h2>
    <div class="static-gallery grid gap-6 sm:grid-cols-2">
        @foreach (['before' => 'Antes', 'after' => 'Después'] as $key => $label)
            <figure>
                <a href="{{ route('media', $project[$key]) }}" aria-label="Ver en tamaño completo: {{ $project[$key.'_alt'] }}">
                    <img src="{{ route('media', $project[$key]) }}" alt="{{ $project[$key.'_alt'] }}" loading="lazy" width="740" height="393">
                </a>
                <figcaption>{{ $label }}</figcaption>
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
