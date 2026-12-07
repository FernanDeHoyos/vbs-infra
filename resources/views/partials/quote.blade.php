<form class="quote-form" method="post" action="{{ route('quotes.store') }}">
    @csrf
    <h3>Solicitud de cotización</h3>
    @if (session('quote_success'))
        <p class="form-message success" role="status">{{ session('quote_success') }}</p>
    @endif
    @if (session('quote_error'))
        <p class="form-message error" role="alert">{{ session('quote_error') }}</p>
    @endif
    @if ($errors->quote->any())
        <p class="form-message error" role="alert">Revisa los campos indicados y vuelve a enviar la solicitud.</p>
    @endif
    <div class="form-row">
        <div class="form-field">
            <label for="name">Nombre</label>
            <input type="text" id="name" name="name" autocomplete="name" maxlength="100" required value="{{ old('name') }}" @error('name', 'quote') aria-invalid="true" aria-describedby="name-error" @enderror>
            @error('name', 'quote') <small class="field-error" id="name-error">{{ $message }}</small> @enderror
        </div>
        <div class="form-field">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email" autocomplete="email" maxlength="254" required value="{{ old('email') }}" @error('email', 'quote') aria-invalid="true" aria-describedby="email-error" @enderror>
            @error('email', 'quote') <small class="field-error" id="email-error">{{ $message }}</small> @enderror
        </div>
    </div>
    <div class="form-field">
        <label for="service">Servicio de interés</label>
        <select id="service" name="service" required @error('service', 'quote') aria-invalid="true" aria-describedby="service-error" @enderror>
            <option value="">Selecciona un servicio</option>
            @foreach (array_keys($services) as $name)
                <option value="{{ $name }}" @selected(old('service', request()->query('servicio')) === $name)>{{ $name }}</option>
            @endforeach
        </select>
        @error('service', 'quote') <small class="field-error" id="service-error">{{ $message }}</small> @enderror
    </div>
    <div class="form-field">
        <label for="description">¿Qué tienes en mente?</label>
        <textarea id="description" name="description" rows="4" minlength="10" maxlength="2000" required @error('description', 'quote') aria-invalid="true" aria-describedby="description-error" @enderror>{{ old('description') }}</textarea>
        @error('description', 'quote') <small class="field-error" id="description-error">{{ $message }}</small> @enderror
    </div>
    @foreach (config('vbs-content.quote_extra_fields') as $field => $label)
        <div class="form-field">
            <label for="quote-{{ $field }}">{{ $label }} (opcional)</label>
            <input id="quote-{{ $field }}" name="details[{{ $field }}]" type="text" maxlength="300" value="{{ old('details.'.$field) }}">
            @error('details.'.$field, 'quote') <small class="field-error">{{ $message }}</small> @enderror
        </div>
    @endforeach
    <div hidden>
        <label for="website">Sitio web</label>
        <input id="website" name="website" type="text" tabindex="-1" autocomplete="off">
    </div>
    <div class="form-field">
        <div class="consent">
            <input type="checkbox" id="consent" name="consent" value="1" required @checked(old('consent') === '1') @error('consent', 'quote') aria-invalid="true" aria-describedby="consent-error" @enderror>
            <label for="consent">Autorizo el uso de mis datos para responder a mi solicitud según el <a href="{{ route('privacy') }}" target="_blank" rel="noopener">aviso de privacidad</a>.</label>
        </div>
        @error('consent', 'quote') <small class="field-error" id="consent-error">{{ $message }}</small> @enderror
    </div>
    <button class="button" type="submit">Enviar solicitud</button>
</form>
