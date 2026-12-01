<nav class="filters" aria-label="Filtrar proyectos por categoría">
    <a href="{{ route($filterRoute) }}{{ $fragment ?? '' }}" @if ($category === null) aria-current="true" @endif>Todos</a>
    @foreach ($categories as $key => $label)
        <a href="{{ route($filterRoute, ['categoria' => $key]) }}{{ $fragment ?? '' }}" @if ($category === $key) aria-current="true" @endif>{{ $label }}</a>
    @endforeach
</nav>
