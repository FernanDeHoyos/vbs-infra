<div class="vbs-admin-brand">
    @php($identity = config('vbs-content.identity'))
    @php($logo = $identity['logo_dark'] ?: $identity['logo'])
    <img src="{{ $logo ? asset($logo) : route('media', 'logo') }}" alt="" width="38" height="38">
    <span><strong>VBS</strong><small>Estudio</small></span>
</div>
