@extends('layouts.site', [
    'title' => 'Aviso de privacidad | VBS Infraestructura y Diseño',
    'description' => 'Conoce cómo VBS usa los datos que compartes al solicitar una cotización.',
    'canonical' => route('privacy'),
])

@section('content')
@include('partials.page-intro', [
    'kicker' => 'VBS Infraestructura y Diseño',
    'heading' => 'Aviso de privacidad',
])
<section class="wrap section policy" aria-label="Tratamiento de datos">
    <div class="policy-panel">
        @forelse (config('vbs-content.privacy_paragraphs') as $paragraph)
            <p>{{ $paragraph }}</p>
        @empty
            <p>VBS Infraestructura y Diseño usa el nombre, correo y detalles que compartes en el formulario para responder a tu solicitud y dar seguimiento a la cotización. La información se remite al correo de VBS encargado de atender solicitudes.</p>
            <p>Puedes solicitar conocer, actualizar, rectificar o suprimir tus datos, o revocar tu autorización, escribiendo a <a href="mailto:{{ config('vbs-content.contact.email') }}">{{ config('vbs-content.contact.email') }}</a>.</p>
        @endforelse
        <a class="text-link" href="{{ route('home') }}#cotizacion">Volver a cotización</a>
    </div>
</section>
@endsection
