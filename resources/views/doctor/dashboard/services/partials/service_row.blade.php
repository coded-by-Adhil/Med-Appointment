{{--
    One service row inside a speciality on "Specialties & Services".
    $groupKey   key of the speciality (specialities[$groupKey]); "__GROUP__" in the templates
    $key        key of the service (services[$key]); "__SERVICE__" in the templates
    $row        field values: saved values, or what was typed before a failed save
--}}
@php
    $row = is_array($row ?? null) ? $row : [];
    $field = fn (string $name) => "specialities[{$groupKey}][services][{$key}][{$name}]";
    $errorKey = fn (string $name) => "specialities.{$groupKey}.services.{$key}.{$name}";
@endphp

<div class="row service-cont js-service-row">
    @if (! empty($row['id']))
        <input type="hidden" name="{{ $field('id') }}" value="{{ $row['id'] }}">
    @endif
    @error($errorKey('id'))
        <div class="col-12"><div class="alert alert-danger py-2">{{ $message }}</div></div>
    @enderror
    <div class="col-md-3">
        <div class="form-wrap">
            <label class="form-label">Service <span class="text-danger">*</span></label>
            <input type="text" name="{{ $field('name') }}" value="{{ $row['name'] ?? '' }}" maxlength="150" placeholder="e.g. General Checkup"
                class="form-control @error($errorKey('name')) is-invalid @enderror">
            @error($errorKey('name'))
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-2">
        <div class="form-wrap">
            <label class="form-label">Price ($) <span class="text-danger">*</span></label>
            <input type="number" name="{{ $field('price') }}" value="{{ $row['price'] ?? '' }}" min="0" max="99999999.99" step="0.01" inputmode="decimal" placeholder="450"
                class="form-control @error($errorKey('price')) is-invalid @enderror">
            @error($errorKey('price'))
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
    <div class="col-md-7">
        <div class="d-flex align-items-start">
            <div class="form-wrap w-100">
                <label class="form-label">About Service</label>
                <input type="text" name="{{ $field('about') }}" value="{{ $row['about'] ?? '' }}" maxlength="255" placeholder="Short note for patients (optional)"
                    class="form-control @error($errorKey('about')) is-invalid @enderror">
                @error($errorKey('about'))
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="form-wrap ms-2">
                <label class="col-form-label d-block">&nbsp;</label>
                <a href="#" class="trash-icon js-delete-service" title="Delete service">Delete</a>
            </div>
        </div>
    </div>
</div>
