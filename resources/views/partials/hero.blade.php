<section class="hero" aria-labelledby="hero-title" aria-roledescription="carrusel"
    x-data="carousel({{ count($slides) }})"
    @focusin="if ($event.target !== $refs.playback) pause()"
    @visibilitychange.document="syncPlayback()"
    @touchstart.passive="startSwipe($event)" @touchend.passive="endSwipe($event)">
    <h1 id="hero-title" class="sr-only">VBS Infraestructura y Diseño en Bucaramanga</h1>
    <div class="hero-gallery">
        @foreach ($slides as $slide)
            <picture class="hero-slide" data-slide="{{ $loop->index }}" data-current="{{ $loop->first ? 'true' : 'false' }}"
                :data-current="active === {{ $loop->index }} ? 'true' : 'false'"
                :data-previous="previous === {{ $loop->index }} ? 'true' : 'false'"
                :aria-hidden="active !== {{ $loop->index }}" @if (!$loop->first) aria-hidden="true" @endif>
                <source media="(max-width: 43rem)" srcset="{{ asset('images/'.$slide['image'].'-movil.webp') }}">
                <img src="{{ asset('images/'.$slide['image'].'.webp') }}" alt="{{ $slide['alt'] }}"
                    width="1672" height="940" @if ($loop->first) fetchpriority="high" @else fetchpriority="low" @endif>
            </picture>
        @endforeach
    </div>
    <div class="wrap hero-layout">
        <div class="hero-copy">
            <div class="hero-stories" aria-live="off">
                @foreach ($slides as $slide)
                    <div class="hero-story" data-story="{{ $loop->index }}" data-current="{{ $loop->first ? 'true' : 'false' }}"
                        :data-current="active === {{ $loop->index }} ? 'true' : 'false'"
                        :data-previous="previous === {{ $loop->index }} ? 'true' : 'false'"
                        :aria-hidden="active !== {{ $loop->index }}" @if (!$loop->first) aria-hidden="true" @endif>
                        <p class="eyebrow">{{ $slide['eyebrow'] }}</p>
                        <h2>{{ $slide['lead'] }} <em>{{ $slide['emphasis'] }}</em></h2>
                        <p class="intro">{{ $slide['summary'] }}</p>
                    </div>
                @endforeach
            </div>
            <div class="actions">
                <a class="button button-accent" href="#cotizacion">Solicitar cotización</a>
                <a class="text-link" href="{{ route('projects.index') }}">Explorar portafolio</a>
            </div>
        </div>
        <div class="hero-footer">
            <div class="carousel-controls" x-cloak role="group" aria-label="Controles del carrusel"
                @pointerenter="hover($event, true)" @pointerleave="hover($event, false)"
                @keydown.left.prevent="step(-1)" @keydown.right.prevent="step(1)">
                @foreach ($slides as $slide)
                    <button type="button" class="carousel-option" @click="choose({{ $loop->index }})"
                        :aria-pressed="active === {{ $loop->index }}">
                        <span class="carousel-track" aria-hidden="true">
                            <span class="carousel-fill" data-progress="{{ $loop->index }}"></span>
                        </span>
                        {{ $slide['caption'] }}
                    </button>
                @endforeach
                @if (count($slides) > 1)
                    <button type="button" class="carousel-playback" x-ref="playback" x-show="canAnimate"
                        @click="playing ? pause() : play()" :aria-label="playing ? 'Pausar carrusel' : 'Reproducir carrusel'">
                        <span aria-hidden="true" :class="playing ? 'icon-pause' : 'icon-play'"></span>
                    </button>
                @endif
            </div>
            <p class="hero-credit">Visualizaciones conceptuales</p>
            <p class="sr-only" role="status" x-text="announcement"></p>
        </div>
    </div>
</section>
