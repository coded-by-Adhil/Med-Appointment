@extends('doctor.body.docotor_master')
@section('doctor')

@php
    // The specialities to show: what was typed before a failed save, otherwise what is
    // saved. A doctor with none gets one blank speciality with one blank service.
    $groups = old('specialities');
    if (! is_array($groups)) {
        $groups = $doctor->doctorSpecialities->values()->map(fn ($doctorSpeciality) => [
            'speciality_id' => $doctorSpeciality->speciality_id,
            'services' => $doctorSpeciality->services->values()->map(fn ($service) => [
                'id' => $service->id,
                'name' => $service->name,
                'price' => $service->price,
                'about' => $service->about,
            ])->all(),
        ])->all();
    }
    if (count($groups) === 0 && ! is_array(old('specialities'))) {
        $groups = [0 => ['speciality_id' => '', 'services' => []]];
    }

    // Every speciality shows at least one service row to type into.
    $groups = array_map(function ($group) {
        $group = is_array($group) ? $group : [];
        $group['services'] = is_array($group['services'] ?? null) && count($group['services']) ? $group['services'] : [0 => []];

        return $group;
    }, $groups);

    // Keys for rows added on the page, so they never clash with the rows shown here.
    $groupKeys = array_filter(array_keys($groups), 'is_int');
    $nextGroupKey = $groupKeys ? max($groupKeys) + 1 : 0;
    $serviceKeys = array_filter(array_merge(...array_map(fn ($group) => array_keys($group['services']), array_values($groups))), 'is_int');
    $nextServiceKey = $serviceKeys ? max($serviceKeys) + 1 : 0;

    $firstKey = array_key_first($groups);
    $maxSpecialities = min(\App\Models\DoctorSpeciality::MAX_PER_DOCTOR, $specialities->count());
@endphp

<div class="dashboard-header">
    <h3>Speciality & Services</h3>
    @if ($specialities->isNotEmpty())
        <ul>
            <li>
                <a href="#" class="btn btn-primary prime-btn" id="addSpeciality">Add New Speciality</a>
            </li>
        </ul>
    @endif
</div>

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Please fix the highlighted fields below. Nothing was saved.
        @error('specialities')
            <br>{{ $message }}
        @enderror
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($specialities->isEmpty())
    <div class="alert alert-warning">
        No specialities have been added to the system yet, so you cannot add services. Please check back later.
    </div>
@else
    <form action="{{ route('specialities.services.update') }}" method="POST" id="doctorServicesForm">
        @csrf

        <div class="accordions" id="list-accord">
            @foreach ($groups as $key => $group)
                @include('doctor.dashboard.services.partials.speciality_item', [
                    'key' => $key,
                    'group' => $group,
                    'specialities' => $specialities,
                    'open' => $errors->has("specialities.$key.*") || ($key === $firstKey && ! $errors->any()),
                ])
            @endforeach
        </div>

        <p class="text-muted js-no-speciality {{ count($groups) ? 'd-none' : '' }}">
            No specialities added. Click "Add New Speciality" to add one, or "Save Changes" to keep the list empty.
        </p>

        <div class="modal-btn text-end">
            <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
            <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
        </div>
    </form>

    {{-- Blank speciality used by "Add New Speciality". __GROUP__ and __SERVICE__ are replaced with fresh numbers. --}}
    <template id="specialityTemplate">
        @include('doctor.dashboard.services.partials.speciality_item', [
            'key' => '__GROUP__',
            'group' => ['speciality_id' => '', 'services' => ['__SERVICE__' => []]],
            'specialities' => $specialities,
            'open' => true,
        ])
    </template>

    {{-- Blank service used by "Add New Service". --}}
    <template id="serviceTemplate">
        @include('doctor.dashboard.services.partials.service_row', ['groupKey' => '__GROUP__', 'key' => '__SERVICE__', 'row' => []])
    </template>
@endif

@endsection

@push('scripts')
<script>
    $(function () {
        var list = $('#list-accord');
        if (!list.length) { return; }

        var nextGroupKey = {{ $nextGroupKey }};
        var nextServiceKey = {{ $nextServiceKey }};
        var maxSpecialities = {{ $maxSpecialities }};
        var maxServices = {{ \App\Models\DoctorSpeciality::MAX_SERVICES }};

        function initSelect(select) {
            select.select2({ width: '100%', minimumResultsForSearch: 10 });
        }

        // A speciality can be chosen once: hide it as an option in the other dropdowns.
        function refreshTaken() {
            var selects = list.find('.js-speciality-select');
            selects.each(function () {
                var own = $(this).val();
                var taken = selects.not(this).map(function () { return $(this).val(); }).get();
                $(this).find('option').each(function () {
                    this.disabled = this.value !== '' && this.value !== own && taken.indexOf(this.value) !== -1;
                });
            });
        }

        function toggleEmpty() {
            $('.js-no-speciality').toggleClass('d-none', list.children('.js-speciality-item').length > 0);
        }

        function serviceHtml(groupKey) {
            return document.getElementById('serviceTemplate').innerHTML
                .replace(/__GROUP__/g, groupKey)
                .replace(/__SERVICE__/g, nextServiceKey++);
        }

        list.find('.js-speciality-select').each(function () { initSelect($(this)); });
        refreshTaken();

        // Add a new blank speciality, open it and close the others.
        $('#addSpeciality').on('click', function (e) {
            e.preventDefault();
            if (list.children('.js-speciality-item').length >= maxSpecialities) {
                alert('You have already added ' + maxSpecialities + ' specialities, the most you can add.');
                return;
            }
            var html = document.getElementById('specialityTemplate').innerHTML
                .replace(/__GROUP__/g, nextGroupKey++)
                .replace(/__SERVICE__/g, nextServiceKey++);
            var item = $(html);
            list.find('.accordion-collapse.show').removeClass('show');
            list.find('.accordion-wrap').addClass('collapsed');
            list.append(item);
            initSelect(item.find('.js-speciality-select'));
            refreshTaken();
            toggleEmpty();
            item[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // Header follows the chosen speciality.
        list.on('change', '.js-speciality-select', function () {
            var item = $(this).closest('.js-speciality-item');
            var name = $(this).val() ? $(this).find('option:selected').text() : 'New Speciality';
            item.find('.js-speciality-label').text(name);
            refreshTaken();
        });

        // "Delete" in a speciality's header: remove it and its services (deleted from the database on save).
        list.on('click', '.js-delete-speciality', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (confirm('Remove this speciality and all its services? They are deleted when you click "Save Changes".')) {
                $(this).closest('.js-speciality-item').remove();
                refreshTaken();
                toggleEmpty();
            }
        });

        // "Add New Service" under a speciality.
        list.on('click', '.js-add-service', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-speciality-item');
            var services = item.find('.js-services');
            if (services.children('.js-service-row').length >= maxServices) {
                alert('You can add up to ' + maxServices + ' services under one speciality.');
                return;
            }
            var row = $(serviceHtml(item.data('key')));
            services.append(row);
            row.find('input[type=text]').first().trigger('focus');
        });

        // Delete one service. A speciality keeps at least one service row.
        list.on('click', '.js-delete-service', function (e) {
            e.preventDefault();
            var row = $(this).closest('.js-service-row');
            if (row.siblings('.js-service-row').length === 0) {
                alert('A speciality needs at least one service. To remove the whole speciality, click "Delete" at the top of it.');
                return;
            }
            if (row.find('input[type=hidden][name$="[id]"]').length && !confirm('Remove this service? It is deleted when you click "Save Changes".')) {
                return;
            }
            row.remove();
        });
    });
</script>
@endpush
