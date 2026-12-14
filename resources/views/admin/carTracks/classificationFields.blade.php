@php($destination = old('destination', isset($carTrack) && $carTrack->classification_status === 'company' ? 'company' : 'driver'))
<div class="form-group">
    <label for="destination">Destino</label>
    <select class="form-control" id="destination" name="destination" required>
        <option value="driver" {{ $destination === 'driver' ? 'selected' : '' }}>Motorista</option>
        <option value="company" {{ $destination === 'company' ? 'selected' : '' }}>Empresa</option>
    </select>
    <span class="help-block">O motorista é identificado automaticamente pela matrícula e pela utilização da viatura na data indicada.</span>
    @error('destination')<span class="help-block">{{ $message }}</span>@enderror
</div>
@isset($drivers)
    <div id="driver-classification-fields" class="form-group">
        <label for="driver_id">Motorista</label>
        <select class="form-control" id="driver_id" name="driver_id">
            <option value="">Atribuir pela utilização da viatura</option>
            @foreach($drivers as $id => $name)
                <option value="{{ $id }}" {{ (string) old('driver_id', $carTrack->classification_reason === 'manual_driver' ? $carTrack->driver_id : '') === (string) $id ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
        @error('driver_id')<span class="help-block">{{ $message }}</span>@enderror
    </div>
@endisset
<div id="company-classification-fields">
    <div class="form-group">
        <label for="reason">Motivo</label>
        <select class="form-control" id="reason" name="reason">
            <option value="">Selecionar motivo</option>
            @foreach(array_intersect_key(App\Models\CarTrack::CLASSIFICATION_REASONS, array_flip(['management_vehicle', 'personal_usage', 'annual_fee'])) as $key => $label)
                <option value="{{ $key }}" {{ old('reason', $carTrack->classification_reason ?? '') === $key ? 'selected' : '' }}>{{ $label }}</option>
            @endforeach
        </select>
        @error('reason')<span class="help-block">{{ $message }}</span>@enderror
    </div>
    <div class="form-group">
        <label for="company_id">Empresa</label>
        <select class="form-control" id="company_id" name="company_id">
            <option value="">Usar a empresa da viatura</option>
            @foreach($companies as $id => $name)
                <option value="{{ $id }}" {{ (string) old('company_id', $carTrack->company_id ?? (session('company_id') ?: ($companies->count() === 1 ? $companies->keys()->first() : ''))) === (string) $id ? 'selected' : '' }}>{{ $name }}</option>
            @endforeach
        </select>
        @error('company_id')<span class="help-block">{{ $message }}</span>@enderror
    </div>
    <p id="annual-fee-help" class="help-block">Na anuidade, indique o valor sem IVA. Será criada uma despesa da empresa com IVA de 23%, marcada como paga na data indicada.</p>
</div>
@section('scripts')
@parent
<script>
$(function () {
    function refreshClassification() {
        const company = $('#destination').val() === 'company';
        $('#company-classification-fields').toggle(company);
        $('#driver-classification-fields').toggle(!company);
        $('#driver_id').prop('disabled', company);
        $('#reason, #company_id').prop('disabled', !company);
        $('#reason').prop('required', company);
        $('#annual-fee-help').toggle(company && $('#reason').val() === 'annual_fee');
    }
    $('#destination, #reason').on('change', refreshClassification);
    refreshClassification();
});
</script>
@endsection
