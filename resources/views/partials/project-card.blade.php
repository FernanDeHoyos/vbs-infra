<article class="project-card" data-reveal>
    <a href="{{ route('projects.show', ['slug' => $slug, ...$query]) }}">
        <img src="{{ $project['cover_photo']['small'] }}" alt="{{ $project['cover_photo']['alt'] }}" loading="lazy" decoding="async" width="740" height="393">
        <div class="project-copy">
            <p class="eyebrow">{{ $categories[$project['category']] }}</p>
            <h3>{{ $project['title'] }}</h3>
            <span class="text-link">Ver proyecto</span>
        </div>
    </a>
</article>
