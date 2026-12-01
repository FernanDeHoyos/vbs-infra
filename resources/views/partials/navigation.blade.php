<a href="{{ route('home') }}#nosotros">Nosotros</a>
<a href="{{ route('home') }}#servicios">Servicios</a>
<a href="{{ route('projects.index') }}" @if (request()->routeIs('projects.*')) aria-current="true" @endif>Portafolio</a>
