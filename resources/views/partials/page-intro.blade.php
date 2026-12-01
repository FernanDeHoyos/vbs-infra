<section class="page-intro ink-section {{ isset($cover) ? 'page-intro--photo' : '' }}">
    @isset($cover)
        <picture class="page-intro-media" aria-hidden="true">
            @isset($mobileCover)
                <source media="(max-width: 43rem)" srcset="{{ $mobileCover }}">
            @endisset
            <img src="{{ $cover }}" alt="" fetchpriority="high">
        </picture>
    @endisset
    <div class="wrap page-intro-copy" data-hero-copy>
        @isset($backLink)
            <a class="text-link back-link" href="{{ $backLink }}">{{ $backLabel }}</a>
        @endisset
        <p class="eyebrow">{{ $kicker }}</p>
        <h1>{{ $heading }}@isset($emphasis) <em>{{ $emphasis }}</em>@endisset</h1>
        @isset($lead)
            <p class="intro">{{ $lead }}</p>
        @endisset
    </div>
    @isset($coverCredit)
        <p class="wrap page-intro-credit">{{ $coverCredit }}</p>
    @endisset
</section>
