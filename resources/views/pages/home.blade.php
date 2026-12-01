@extends('layouts.site')

@section('content')
@include('partials.hero')

<section id="nosotros" class="section about">
    <div class="wrap about-layout">
        <div class="about-copy" data-reveal="stagger">
            <p class="eyebrow">El estudio</p>
            <h2>Del concepto <em>a la obra.</em></h2>
            <p class="section-lead">Somos VBS Infraestructura y Diseño. Acompañamos a nuestros clientes desde las primeras decisiones de diseño hasta la ejecución, integrando distribución, materiales y presupuesto en cada etapa.</p>
        </div>
        @if ($featuredProject)
            <figure class="about-photo" data-reveal>
                <div class="about-photo-frame">
                    <img src="{{ route('media', $featuredProject['after']) }}" alt="{{ $featuredProject['after_alt'] }}" width="740" height="393" loading="lazy" decoding="async" data-parallax>
                </div>
                <figcaption>{{ $featuredProject['title'] }} · Portafolio VBS</figcaption>
            </figure>
        @endif
    </div>
</section>

<section id="servicios" class="section services ink-section">
    <div class="wrap services-layout">
        <div class="services-heading" data-reveal="stagger">
            <p class="eyebrow">Servicios</p>
            <h2>Diseño <em>y ejecución.</em></h2>
            <p>Acompañamos tu proyecto desde las primeras decisiones hasta la ejecución de la obra.</p>
        </div>
        <div class="service-grid" data-reveal="stagger">
            @foreach ($services as $name => $summary)
                <a class="service-card" id="servicio-{{ Str::slug($name) }}" href="{{ route('home', ['servicio' => $name]) }}#cotizacion">
                    <h3>{{ $name }}</h3>
                    <p>{{ $summary }}</p>
                    <span class="text-link">Cotizar servicio</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section id="portafolio" class="section portfolio">
    <div class="wrap">
        <div class="section-head" data-reveal>
            <div>
                <p class="eyebrow">Portafolio</p>
                <h2>Espacios <em>transformados.</em></h2>
            </div>
            <a class="button button-outline" href="{{ route('projects.index', $category ? ['categoria' => $category] : []) }}">Ver todos los proyectos</a>
        </div>
        @if ($category)
            @include('partials.filters', ['filterRoute' => 'home', 'fragment' => '#portafolio'])
        @endif
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($projects as $slug => $project)
                @include('partials.project-card', ['query' => $category ? ['categoria' => $category] : []])
            @empty
                <p class="empty-state">No hay proyectos publicados en esta categoría.</p>
            @endforelse
        </div>
    </div>
</section>

<section id="cotizacion" class="section contact ink-section">
    <div class="wrap contact-grid grid items-start gap-10 lg:grid-cols-2 lg:gap-16">
        <div data-reveal="stagger">
            <p class="eyebrow">Cotización y contacto</p>
            <h2>Hablemos de <em>tu proyecto.</em></h2>
            <p class="contact-lead">Cuéntanos qué espacio quieres transformar y en qué etapa está tu proyecto.</p>
            <address>
                {{ $contact['location'] }}<br>
                <a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a><br>
                <a href="tel:{{ $contact['telephone'] }}">{{ $contact['phone'] }}</a>
            </address>
            <a class="button button-accent" href="{{ $contact['whatsapp'] }}">Escribir por WhatsApp</a>
        </div>
        @include('partials.quote')
    </div>
</section>
@endsection
