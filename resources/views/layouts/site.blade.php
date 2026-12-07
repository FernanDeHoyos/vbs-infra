<!doctype html>
<html lang="es-CO">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'VBS Infraestructura y Diseño | Arquitectura en Bucaramanga' }}</title>
    <meta name="description" content="{{ $description ?? 'Arquitectura, diseño de interiores, remodelaciones y construcción en Bucaramanga, Santander.' }}">
    <link rel="canonical" href="{{ $canonical ?? route('home') }}">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'VBS Infraestructura y Diseño' }}">
    <meta property="og:description" content="{{ $description ?? 'Arquitectura y remodelaciones en Bucaramanga, Santander.' }}">
    <meta property="og:image" content="{{ $socialImage ?? asset('images/'.config('vbs.slides.0.image').'.webp') }}">
    <meta name="theme-color" content="#14232e">
    @php
        $identity = config('vbs-content.identity');
        $logo = $identity['logo_dark'] ?: $identity['logo'];
        $brandLogo = $logo ? asset($logo) : route('media', 'logo');
        $colors = array_filter(array_intersect_key($identity['brand_colors'], array_flip(['ink', 'paper', 'accent'])),
            fn ($color) => is_string($color) && preg_match('/^#[0-9a-f]{6}$/iD', $color));
    @endphp
    <link rel="icon" href="{{ $identity['logo'] ? asset($identity['logo']) : $brandLogo }}">
    @if ($colors)
        <style>:root { @foreach ($colors as $key => $color) --color-{{ $key }}: {{ $color }}; @endforeach }</style>
    @endif
    @vite(['resources/css/site.css', 'resources/js/site.js'])
</head>
<body id="arriba">
    <a class="skip" href="#contenido">Saltar al contenido</a>
    <header class="site-header">
        <div class="wrap header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="VBS Infraestructura y Diseño, inicio">
                <img src="{{ $brandLogo }}" alt="" width="46" height="46">
                <span>VBS <small>Infraestructura y Diseño</small></span>
            </a>
            <nav class="navigation" aria-label="Principal">
                @include('partials.navigation')
            </nav>
            <a class="button button-outline header-quote" href="{{ route('home') }}#cotizacion">Solicitar cotización</a>
            <details class="mobile-menu" x-data @keydown.escape="$el.open = false; $refs.toggle.focus()">
                <summary x-ref="toggle">Menú<span aria-hidden="true"></span></summary>
                <nav aria-label="Principal móvil" @click="if ($event.target.closest('a')) $el.closest('details').open = false">
                    @include('partials.navigation')
                    <a href="{{ route('home') }}#cotizacion">Solicitar cotización</a>
                </nav>
            </details>
        </div>
    </header>
    <main id="contenido">
        @yield('content')
    </main>
    @include('partials.footer', ['footerContact' => config('vbs-content.contact')])
</body>
</html>
