@extends('layouts.site', ['socialImage' => $slides[0]['url'] ?? route('media', 'logo')])

@section('content')
@if ($slides)
    @include('partials.hero')
@else
    @include('partials.page-intro', [
        'kicker' => 'Arquitectura y diseño en Bucaramanga',
        'heading' => config('vbs-content.company.tagline') ?: 'VBS Infraestructura y Diseño',
    ])
@endif

<section id="nosotros" class="section about">
    <div class="wrap about-layout">
        <div class="about-copy" data-reveal="stagger">
            <p class="eyebrow">El estudio</p>
            <h2>
                @if ($tagline = config('vbs-content.company.tagline'))
                    {{ $tagline }}
                @else
                    Del concepto <em>a la obra.</em>
                @endif
            </h2>
            <p class="section-lead">{{ config('vbs-content.company.description') }}</p>
            @php
                $company = config('vbs-content.company');
                $facts = array_filter([
                    'Misión' => $company['mission'],
                    'Visión' => $company['vision'],
                    'Valores' => implode(', ', $company['values']),
                    'Experiencia' => $company['experience_years'] ? $company['experience_years'].' años' : null,
                    'Diferenciadores' => implode(', ', $company['differentiators']),
                    'Cobertura' => implode(', ', $company['coverage']),
                ]);
            @endphp
            @if ($facts)
                <dl class="company-facts">
                    @foreach ($facts as $label => $value)
                        <dt>{{ $label }}</dt>
                        <dd>{{ $value }}</dd>
                    @endforeach
                </dl>
            @endif
        </div>
        @if ($featuredProject)
            <figure class="about-photo" data-reveal>
                <div class="about-photo-frame">
                    <img src="{{ $featuredProject['cover_photo']['small'] }}" alt="{{ $featuredProject['cover_photo']['alt'] }}" width="740" height="393" loading="lazy" decoding="async" data-parallax>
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
                    @if ($photo = config('vbs-content.service_photos')[$name] ?? null)
                        <img src="{{ asset($photo['path']) }}" alt="{{ $photo['alt'] ?? '' }}" width="720" height="405" loading="lazy" decoding="async">
                    @endif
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

@if ($testimonials = config('vbs-content.testimonials'))
    <section class="section" aria-labelledby="testimonials-title">
        <div class="wrap">
            <h2 id="testimonials-title">Testimonios</h2>
            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($testimonials as $testimonial)
                    <figure>
                        <blockquote>{{ $testimonial['quote'] }}</blockquote>
                        <figcaption class="mt-2 font-bold">{{ $testimonial['name'] }}</figcaption>
                    </figure>
                @endforeach
            </div>
        </div>
    </section>
@endif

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
                @if ($contact['address']) <br>{{ $contact['address'] }} @endif
                @if ($contact['hours']) <br>{{ $contact['hours'] }} @endif
            </address>
            <a class="button button-accent" href="{{ $contact['whatsapp'] }}">Escribir por WhatsApp</a>
        </div>
        @include('partials.quote')
    </div>
</section>
@endsection
