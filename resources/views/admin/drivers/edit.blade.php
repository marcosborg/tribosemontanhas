@extends('layouts.admin')
@section('styles')
@parent
@include('admin.drivers.partials.formStyles')
@endsection
@section('content')
<div class="content">

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">
                    {{ trans('global.edit') }} {{ trans('cruds.driver.title_singular') }}
                </div>
                <div class="panel-body">
                    <form method="POST" action="{{ route("admin.drivers.update", [$driver->id]) }}"
                        enctype="multipart/form-data">
                        @method('PUT')
                        @csrf
                        <ul class="nav nav-tabs driver-tabs" role="tablist">
<li role="presentation" class="active"><a href="#driver-personal" role="tab" aria-controls="driver-personal" aria-selected="true" data-toggle="tab">Dados pessoais</a></li>
<li role="presentation" class=""><a href="#driver-platforms" role="tab" aria-controls="driver-platforms" aria-selected="false" data-toggle="tab">Plataformas e trabalho</a></li>
<li role="presentation" class=""><a href="#driver-activity" role="tab" aria-controls="driver-activity" aria-selected="false" data-toggle="tab">Atividade e contrato</a></li>
<li role="presentation" class=""><a href="#driver-other" role="tab" aria-controls="driver-other" aria-selected="false" data-toggle="tab">Outros campos</a></li>
</ul>
<div class="tab-content driver-form-tabs">
<section class="tab-pane active" role="tabpanel" id="driver-personal"><h3>Dados pessoais</h3><div class="driver-field-grid">
<div class="form-group {{ $errors->has('user') ? 'has-error' : '' }}">
                            <label for="user_id">{{ trans('cruds.driver.fields.user') }}</label>
                            <select class="form-control select2" name="user_id" id="user_id">
                                @foreach($users as $id => $entry)
                                <option value="{{ $id }}" {{ (old('user_id') ? old('user_id') : $driver->user->id ?? '')
                                    == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('user'))
                            <span class="help-block" role="alert">{{ $errors->first('user') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.user_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('code') ? 'has-error' : '' }}">
                            <label class="required" for="code">{{ trans('cruds.driver.fields.code') }}</label>
                            <input class="form-control" type="text" name="code" id="code"
                                value="{{ old('code', $driver->code) }}" required>
                            @if($errors->has('code'))
                            <span class="help-block" role="alert">{{ $errors->first('code') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.code_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('name') ? 'has-error' : '' }}">
                            <label class="required" for="name">{{ trans('cruds.driver.fields.name') }}</label>
                            <input class="form-control" type="text" name="name" id="name"
                                value="{{ old('name', $driver->name) }}" required>
                            @if($errors->has('name'))
                            <span class="help-block" role="alert">{{ $errors->first('name') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.name_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('document_type') ? 'has-error' : '' }}">
                            <label for="document_type">{{ trans('cruds.driver.fields.document_type') }}</label>
                            <select class="form-control" name="document_type" id="document_type">
                                <option value="">{{ trans('global.pleaseSelect') }}</option>
                                @foreach($document_types as $value => $label)
                                    <option value="{{ $value }}" {{ old('document_type', $driver->document_type) === $value ? 'selected' : '' }}>{{ $label }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('document_type'))
                            <span class="help-block" role="alert">{{ $errors->first('document_type') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.document_type_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('citizen_card') ? 'has-error' : '' }}">
                            <label for="citizen_card">{{ trans('cruds.driver.fields.citizen_card') }}</label>
                            <input class="form-control" type="text" name="citizen_card" id="citizen_card"
                                value="{{ old('citizen_card', $driver->citizen_card) }}">
                            @if($errors->has('citizen_card'))
                            <span class="help-block" role="alert">{{ $errors->first('citizen_card') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.citizen_card_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('driver_vat') ? 'has-error' : '' }}">
                            <label for="driver_vat">{{ trans('cruds.driver.fields.driver_vat') }}</label>
                            <input class="form-control" type="text" name="driver_vat" id="driver_vat"
                                value="{{ old('driver_vat', $driver->driver_vat) }}">
                            @if($errors->has('driver_vat'))
                            <span class="help-block" role="alert">{{ $errors->first('driver_vat') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.driver_vat_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('payment_vat') ? 'has-error' : '' }}">
                            <label for="payment_vat">{{ trans('cruds.driver.fields.payment_vat') }}</label>
                            <input class="form-control" type="text" name="payment_vat" id="payment_vat"
                                value="{{ old('payment_vat', $driver->payment_vat) }}">
                            @if($errors->has('payment_vat'))
                            <span class="help-block" role="alert">{{ $errors->first('payment_vat') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.payment_vat_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('driver_license') ? 'has-error' : '' }}">
                            <label for="driver_license">{{ trans('cruds.driver.fields.driver_license') }}</label>
                            <input class="form-control" type="text" name="driver_license" id="driver_license"
                                value="{{ old('driver_license', $driver->driver_license) }}">
                            @if($errors->has('driver_license'))
                            <span class="help-block" role="alert">{{ $errors->first('driver_license') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.driver_license_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('address') ? 'has-error' : '' }}">
                            <label for="address">{{ trans('cruds.driver.fields.address') }}</label>
                            <input class="form-control" type="text" name="address" id="address"
                                value="{{ old('address', $driver->address) }}">
                            @if($errors->has('address'))
                            <span class="help-block" role="alert">{{ $errors->first('address') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.address_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('zip') ? 'has-error' : '' }}">
                            <label for="zip">{{ trans('cruds.driver.fields.zip') }}</label>
                            <input class="form-control" type="text" name="zip" id="zip"
                                value="{{ old('zip', $driver->zip) }}">
                            @if($errors->has('zip'))
                            <span class="help-block" role="alert">{{ $errors->first('zip') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.zip_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('city') ? 'has-error' : '' }}">
                            <label for="city">{{ trans('cruds.driver.fields.city') }}</label>
                            <input class="form-control" type="text" name="city" id="city"
                                value="{{ old('city', $driver->city) }}">
                            @if($errors->has('city'))
                            <span class="help-block" role="alert">{{ $errors->first('city') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.city_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('phone') ? 'has-error' : '' }}">
                            <label for="phone">{{ trans('cruds.driver.fields.phone') }}</label>
                            <input class="form-control" type="text" name="phone" id="phone"
                                value="{{ old('phone', $driver->phone) }}">
                            @if($errors->has('phone'))
                            <span class="help-block" role="alert">{{ $errors->first('phone') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.phone_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('email') ? 'has-error' : '' }}">
                            <label for="email">{{ trans('cruds.driver.fields.email') }}</label>
                            <input class="form-control" type="email" name="email" id="email"
                                value="{{ old('email', $driver->email) }}">
                            @if($errors->has('email'))
                            <span class="help-block" role="alert">{{ $errors->first('email') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.email_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('iban') ? 'has-error' : '' }}">
                            <label for="iban">{{ trans('cruds.driver.fields.iban') }}</label>
                            <input class="form-control" type="text" name="iban" id="iban"
                                value="{{ old('iban', $driver->iban) }}">
                            @if($errors->has('iban'))
                            <span class="help-block" role="alert">{{ $errors->first('iban') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.iban_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('swift') ? 'has-error' : '' }}">
                            <label for="swift">{{ trans('cruds.driver.fields.swift') }}</label>
                            <input class="form-control" type="text" name="swift" id="swift" value="{{ old('swift', $driver->swift) }}">
                            @if($errors->has('swift'))
                                <span class="help-block" role="alert">{{ $errors->first('swift') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.swift_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('emergency_contact') ? 'has-error' : '' }}">
                            <label for="emergency_contact">{{ trans('cruds.driver.fields.emergency_contact') }}</label>
                            <input class="form-control" type="text" name="emergency_contact" id="emergency_contact"
                                value="{{ old('emergency_contact', $driver->emergency_contact) }}">
                            @if($errors->has('emergency_contact'))
                            <span class="help-block" role="alert">{{ $errors->first('emergency_contact') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.emergency_contact_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('contract_vat') ? 'has-error' : '' }}">
                            <label class="required" for="contract_vat_id">{{ trans('cruds.driver.fields.contract_vat')
                                }}</label>
                            <select class="form-control select2" name="contract_vat_id" id="contract_vat_id" required>
                                <option value="">{{ trans('global.pleaseSelect') }}</option>
                                @foreach($contract_vats as $id => $contract_vat)
                                <option value="{{ $contract_vat->id }}" {{ (old('contract_vat_id') ?
                                    old('contract_vat_id') : $driver->contract_vat->id ?? '') == $contract_vat->id ?
                                    'selected' : '' }}>{{ $contract_vat->name }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('contract_vat'))
                            <span class="help-block" role="alert">{{ $errors->first('contract_vat') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.contract_vat_helper') }}</span>
                        </div>
</div></section>
<section class="tab-pane " role="tabpanel" id="driver-platforms"><h3>Plataformas e trabalho</h3><div class="driver-field-grid">
<div class="form-group {{ $errors->has('cards') ? 'has-error' : '' }}">
                            <label for="cards">{{ trans('cruds.driver.fields.cards') }}</label>
                            <div style="padding-bottom: 4px">
                                <span class="btn btn-info btn-xs select-all" style="border-radius: 0">{{ trans('global.select_all') }}</span>
                                <span class="btn btn-info btn-xs deselect-all" style="border-radius: 0">{{ trans('global.deselect_all') }}</span>
                            </div>
                            <select class="form-control select2" name="cards[]" id="cards" multiple>
                                @foreach($cards as $id => $card)
                                    <option value="{{ $id }}" {{ (in_array($id, old('cards', [])) || $driver->cards->contains($id)) ? 'selected' : '' }}>{{ $card }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('cards'))
                                <span class="help-block" role="alert">{{ $errors->first('cards') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.cards_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('uber_uuid') ? 'has-error' : '' }}">
                            <label for="uber_uuid">{{ trans('cruds.driver.fields.uber_uuid') }}</label>
                            <input class="form-control" type="text" name="uber_uuid" id="uber_uuid"
                                value="{{ old('uber_uuid', $driver->uber_uuid) }}">
                            @if($errors->has('uber_uuid'))
                            <span class="help-block" role="alert">{{ $errors->first('uber_uuid') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.uber_uuid_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('bolt_name') ? 'has-error' : '' }}">
                            <label for="bolt_name">{{ trans('cruds.driver.fields.bolt_name') }}</label>
                            <input class="form-control" type="text" name="bolt_name" id="bolt_name"
                                value="{{ old('bolt_name', $driver->bolt_name) }}">
                            @if($errors->has('bolt_name'))
                            <span class="help-block" role="alert">{{ $errors->first('bolt_name') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.bolt_name_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('weekly_km_allowance') ? 'has-error' : '' }}">
                            <label class="required" for="weekly_km_allowance">Limite semanal de quilómetros</label>
                            <input class="form-control" type="number" name="weekly_km_allowance" id="weekly_km_allowance" required min="0" step="0.01" value="{{ old('weekly_km_allowance', $driver->weekly_km_allowance) }}">
                            @if($errors->has('weekly_km_allowance'))<span class="help-block">{{ $errors->first('weekly_km_allowance') }}</span>@endif
                            <span class="help-block">Quilómetros incluídos por semana antes de calcular km extra.</span>
                        </div>
</div></section>
<section class="tab-pane " role="tabpanel" id="driver-activity"><h3>Atividade e contrato</h3><div class="driver-field-grid">
<div class="form-group {{ $errors->has('start_date') ? 'has-error' : '' }}">
                            <label for="start_date">{{ trans('cruds.driver.fields.start_date') }}</label>
                            <input class="form-control date" type="text" name="start_date" id="start_date"
                                value="{{ old('start_date', $driver->start_date) }}">
                            @if($errors->has('start_date'))
                            <span class="help-block" role="alert">{{ $errors->first('start_date') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.start_date_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('end_date') ? 'has-error' : '' }}">
                            <label for="end_date">{{ trans('cruds.driver.fields.end_date') }}</label>
                            <input class="form-control date" type="text" name="end_date" id="end_date"
                                value="{{ old('end_date', $driver->end_date) }}">
                            @if($errors->has('end_date'))
                            <span class="help-block" role="alert">{{ $errors->first('end_date') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.end_date_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('reason') ? 'has-error' : '' }}">
                            <label for="reason">{{ trans('cruds.driver.fields.reason') }}</label>
                            <input class="form-control" type="text" name="reason" id="reason"
                                value="{{ old('reason', $driver->reason) }}">
                            @if($errors->has('reason'))
                            <span class="help-block" role="alert">{{ $errors->first('reason') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.reason_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('notes') ? 'has-error' : '' }}">
                            <label for="notes">{{ trans('cruds.driver.fields.notes') }}</label>
                            <textarea class="form-control" name="notes"
                                id="notes">{{ old('notes', $driver->notes) }}</textarea>
                            @if($errors->has('notes'))
                            <span class="help-block" role="alert">{{ $errors->first('notes') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.notes_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('contract') ? 'has-error' : '' }}">
                            <label for="contract">{{ trans('cruds.driver.fields.contract') }}</label>
                            <div class="needsclick dropzone" id="contract-dropzone">
                            </div>
                            @if($errors->has('contract'))
                            <span class="help-block" role="alert">{{ $errors->first('contract') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.contract_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('company') ? 'has-error' : '' }}">
                            <label for="company_id">{{ trans('cruds.driver.fields.company') }}</label>
                            <select class="form-control select2" name="company_id" id="company_id">
                                @foreach($companies as $id => $entry)
                                <option value="{{ $id }}" {{ (old('company_id') ? old('company_id') : $driver->
                                    company->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('company'))
                            <span class="help-block" role="alert">{{ $errors->first('company') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.company_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('state') ? 'has-error' : '' }}">
                            <label class="required" for="state_id">{{ trans('cruds.driver.fields.state') }}</label>
                            <select class="form-control select2" name="state_id" id="state_id" required>
                                @foreach($states as $id => $entry)
                                <option value="{{ $id }}" {{ (old('state_id') ? old('state_id') : $driver->state->id ??
                                    '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('state'))
                            <span class="help-block" role="alert">{{ $errors->first('state') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.state_helper') }}</span>
                        </div>
</div></section>
<section class="tab-pane " role="tabpanel" id="driver-other"><h3>Outros campos</h3><div class="driver-field-grid">
<div class="form-group {{ $errors->has('card') ? 'has-error' : '' }}">
                            <label for="card_id">{{ trans('cruds.driver.fields.card') }}</label>
                            <select class="form-control select2" name="card_id" id="card_id">
                                @foreach($cards as $id => $entry)
                                <option value="{{ $id }}" {{ (old('card_id') ? old('card_id') : $driver->card->id ?? '')
                                    == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('card'))
                            <span class="help-block" role="alert">{{ $errors->first('card') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.card_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('electric') ? 'has-error' : '' }}">
                            <label for="electric_id">{{ trans('cruds.driver.fields.electric') }}</label>
                            <select class="form-control select2" name="electric_id" id="electric_id">
                                @foreach($electrics as $id => $entry)
                                <option value="{{ $id }}" {{ (old('electric_id') ? old('electric_id') : $driver->
                                    electric->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('electric'))
                            <span class="help-block" role="alert">{{ $errors->first('electric') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.electric_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('tool_card') ? 'has-error' : '' }}">
                            <label for="tool_card_id">{{ trans('cruds.driver.fields.tool_card') }}</label>
                            <select class="form-control select2" name="tool_card_id" id="tool_card_id">
                                @foreach($tool_cards as $id => $entry)
                                    <option value="{{ $id }}" {{ (old('tool_card_id') ? old('tool_card_id') : $driver->tool_card->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('tool_card'))
                                <span class="help-block" role="alert">{{ $errors->first('tool_card') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.tool_card_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('local') ? 'has-error' : '' }}">
                            <label for="local_id">{{ trans('cruds.driver.fields.local') }}</label>
                            <select class="form-control select2" name="local_id" id="local_id">
                                @foreach($locals as $id => $entry)
                                <option value="{{ $id }}" {{ (old('local_id') ? old('local_id') : $driver->local->id ??
                                    '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                                @endforeach
                            </select>
                            @if($errors->has('local'))
                            <span class="help-block" role="alert">{{ $errors->first('local') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.local_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('license_plate') ? 'has-error' : '' }}">
                            <label for="license_plate">{{ trans('cruds.driver.fields.license_plate') }}</label>
                            <input class="form-control" type="text" name="license_plate" id="license_plate"
                                value="{{ old('license_plate', $driver->license_plate) }}">
                            @if($errors->has('license_plate'))
                            <span class="help-block" role="alert">{{ $errors->first('license_plate') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.license_plate_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('brand') ? 'has-error' : '' }}">
                            <label for="brand">{{ trans('cruds.driver.fields.brand') }}</label>
                            <input class="form-control" type="text" name="brand" id="brand"
                                value="{{ old('brand', $driver->brand) }}">
                            @if($errors->has('brand'))
                            <span class="help-block" role="alert">{{ $errors->first('brand') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.brand_helper') }}</span>
                        </div>
<div class="form-group {{ $errors->has('model') ? 'has-error' : '' }}">
                            <label for="model">{{ trans('cruds.driver.fields.model') }}</label>
                            <input class="form-control" type="text" name="model" id="model"
                                value="{{ old('model', $driver->model) }}">
                            @if($errors->has('model'))
                            <span class="help-block" role="alert">{{ $errors->first('model') }}</span>
                            @endif
                            <span class="help-block">{{ trans('cruds.driver.fields.model_helper') }}</span>
                        </div>
</div></section>
</div>

                        <div class="form-group">
                            <button class="btn btn-danger" type="submit">
                                {{ trans('global.save') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>



        </div>
    </div>
</div>
@endsection

@section('scripts')
@parent
@include('admin.drivers.partials.formTabs')
<script>
    var uploadedContractMap = {}
    Dropzone.options.contractDropzone = {
        url: '{{ route('admin.drivers.storeMedia') }}',
        maxFilesize: 10, // MB
        addRemoveLinks: true,
        headers: {
            'X-CSRF-TOKEN': "{{ csrf_token() }}"
        },
        params: {
            size: 10
        },
        success: function (file, response) {
            $('form').append('<input type="hidden" name="contract[]" value="' + response.name + '">')
            uploadedContractMap[file.name] = response.name
        },
        removedfile: function (file) {
            file.previewElement.remove()
            var name = ''
            if (typeof file.file_name !== 'undefined') {
                name = file.file_name
            } else {
                name = uploadedContractMap[file.name]
            }
            $('form').find('input[name="contract[]"][value="' + name + '"]').remove()
        },
        init: function () {
@if(isset($driver) && $driver->contract)
            var files = {!! json_encode($driver->contract) !!}
            for (var i in files) {
                var file = files[i]
                this.options.addedfile.call(this, file)
                file.previewElement.classList.add('dz-complete')
                $('form').append('<input type="hidden" name="contract[]" value="' + file.file_name + '">')
            }
@endif
        },
        error: function (file, response) {
            if ($.type(response) === 'string') {
                var message = response
            } else {
                var message = response.errors.file
            }
            file.previewElement.classList.add('dz-error')
            _ref = file.previewElement.querySelectorAll('[data-dz-errormessage]')
            _results = []
            for (_i = 0, _len = _ref.length; _i < _len; _i++) {
                node = _ref[_i]
                _results.push(node.textContent = message)
            }

            return _results
        }
    }
</script>
@endsection
