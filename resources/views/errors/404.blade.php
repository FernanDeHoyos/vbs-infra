@extends('layouts.site', ['title' => 'Página no encontrada | VBS'])

@section('content')
@include('partials.page-intro', [
    'kicker' => 'Error 404',
    'heading' => 'Página no encontrada',
    'lead' => 'Consulta el portafolio para ver los proyectos disponibles.',
])
<section class="wrap section policy" aria-label="Volver al sitio">
    <a class="button" href="{{ route('projects.index') }}">Ver el portafolio</a>
</section>
@endsection
