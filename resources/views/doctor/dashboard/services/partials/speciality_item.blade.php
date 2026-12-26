{{--
    One speciality (accordion item) with its services on "Specialties & Services".
    $key            key used in the field names (specialities[$key][...]); "__GROUP__" in the "Add New" template
    $group          ['speciality_id' => ..., 'services' => [key => row, ...]]
    $specialities   all specialities from the admin list (id, name)
    $open           whether the item starts expanded
--}}
@php
    $group = is_array($group ?? null) ? $group : [];
    $selectedId = (string) ($group['speciality_id'] ?? '');
    $label = $specialities->firstWhere('id', (int) $selectedId)?->name ?? 'New Speciality';
    $services = is_array($group['services'] ?? null) ? $group['services'] : [];
    $errorKey = "specialities.{$key}.speciality_id";
@endphp

<div class="user-accordion-item js-speciality-item" data-key="{{ $key }}">
    <a href="#" class="accordion-wrap {{ $open ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#speciality-{{ $key }}">
        <div class="js-speciality-label">{{ $label }}</div><span class="js-delete-speciality">Delete</span>
    </a>
    <div class="accordion-collapse collapse {{ $open ? 'show' : '' }}" id="speciality-{{ $key }}" data-bs-parent="#list-accord">
        <div class="content-collapse">
            <div class="add-service-info">
                <div class="add-info">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-wrap">
                                <label class="form-label">Speciality <span class="text-danger">*</span></label>
                                <select name="specialities[{{ $key }}][speciality_id]" class="form-select js-speciality-select">
                                    <option value="">Select Speciality</option>
                                    @foreach ($specialities as $speciality)
                                        <option value="{{ $speciality->id }}" @selected($selectedId === (string) $speciality->id)>{{ $speciality->name }}</option>
                                    @endforeach
                                </select>
                                @error($errorKey)
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="js-services">
                        @foreach ($services as $serviceKey => $row)
                            @include('doctor.dashboard.services.partials.service_row', [
                                'groupKey' => $key,
                                'key' => $serviceKey,
                                'row' => $row,
                            ])
                        @endforeach
                    </div>
                    @error("specialities.{$key}.services")
                        <div class="text-danger small mb-3">{{ $message }}</div>
                    @enderror
                </div>
                <div class="text-end">
                    <a href="#" class="more-item mb-0 js-add-service">Add New Service</a>
                </div>
            </div>
        </div>
    </div>
</div>
