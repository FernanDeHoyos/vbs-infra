<footer class="footer">
    <div class="wrap">
        <div class="footer-grid">
            <div class="footer-studio">
                <a class="brand" href="{{ route('home') }}" aria-label="Ir al inicio de VBS">
                    <img src="{{ $brandLogo }}" alt="" width="46" height="46" loading="lazy">
                    <span>VBS <small>Infraestructura y Diseño</small></span>
                </a>
                <p>Arquitectura, interiores y construcción en Santander.</p>
            </div>
            <nav class="footer-column" aria-label="Explorar el sitio">
                <h2>Explorar</h2>
                <ul>
                    <li><a href="{{ route('home') }}#nosotros">Nosotros</a></li>
                    <li><a href="{{ route('projects.index') }}">Portafolio</a></li>
                    <li><a href="{{ route('home') }}#cotizacion">Solicitar cotización</a></li>
                </ul>
            </nav>
            <nav class="footer-column" aria-label="Servicios de VBS">
                <h2>Servicios</h2>
                <ul>
                    @foreach (array_keys(config('vbs-content.services')) as $service)
                        <li><a href="{{ route('home') }}#servicio-{{ Str::slug($service) }}">{{ $service }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="footer-column">
                <h2>Contacto</h2>
                <address>
                    <span>{{ $footerContact['location'] }}</span>
                    <a href="mailto:{{ $footerContact['email'] }}">{{ $footerContact['email'] }}</a>
                    <a href="tel:{{ $footerContact['telephone'] }}">{{ $footerContact['phone'] }}</a>
                    @if ($footerContact['address']) <span>{{ $footerContact['address'] }}</span> @endif
                    @if ($footerContact['hours']) <span>{{ $footerContact['hours'] }}</span> @endif
                </address>
                <div class="footer-social">
                    <a href="{{ $footerContact['whatsapp'] }}">WhatsApp</a>
                    <a href="{{ $footerContact['instagram'] }}">Instagram</a>
                    @foreach ($footerContact['social_links'] as $name => $url)
                        <a href="{{ $url }}">{{ $name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>© {{ now()->year }} VBS Infraestructura y Diseño</p>
            <a href="{{ route('privacy') }}">Aviso de privacidad</a>
            <a href="#arriba">Volver al inicio de la página</a>
        </div>
    </div>
</footer>
