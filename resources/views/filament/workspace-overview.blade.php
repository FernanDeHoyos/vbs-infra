<x-filament-widgets::widget>
    <section class="vbs-admin-welcome" aria-labelledby="workspace-heading"
        style="--vbs-workspace-image: url('{{ asset('images/hero-interiores.webp') }}')">
        <div>
            <p>Infraestructura y Diseño</p>
            <h2 id="workspace-heading">Gestiona tu sitio</h2>
        </div>
        <a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">
            Ver sitio público <x-filament::icon :icon="\Filament\Support\Icons\Heroicon::OutlinedArrowUpRight" />
        </a>
    </section>
    <nav class="vbs-admin-grid" aria-label="Secciones del panel">
        @foreach ($cards as $card)
            <a class="vbs-admin-card" href="{{ $card['url'] }}">
                <span class="vbs-admin-card-icon"><x-filament::icon :icon="$card['icon']" /></span>
                <span class="vbs-admin-card-detail">{{ $card['detail'] }}</span>
                <h3>{{ $card['title'] }}</h3>
                <p>{{ $card['description'] }}</p>
                <x-filament::icon class="vbs-admin-card-arrow" :icon="\Filament\Support\Icons\Heroicon::OutlinedArrowRight" />
            </a>
        @endforeach
    </nav>
</x-filament-widgets::widget>
