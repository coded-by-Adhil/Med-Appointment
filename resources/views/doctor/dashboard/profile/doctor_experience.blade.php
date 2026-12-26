@extends('doctor.body.docotor_master')
@section('doctor')

@php
    // Saved entries by id (for logos), and the rows to show: what was typed before a
    // failed save, otherwise what is saved. A doctor with none gets one blank entry.
    $savedById = $doctor->experiences->keyBy('id');

    $rows = old('experiences');
    if (! is_array($rows)) {
        $rows = $doctor->experiences->values()->map(fn ($experience) => [
            'id' => $experience->id,
            'title' => $experience->title,
            'hospital' => $experience->hospital,
            'location' => $experience->location,
            'employment_type' => $experience->employment_type->value,
            'job_description' => $experience->job_description,
            'start_date' => $experience->start_date?->format('d/m/Y'),
            'end_date' => $experience->end_date?->format('d/m/Y'),
            'is_current' => $experience->is_current,
        ])->all();
    }
    if (count($rows) === 0 && ! is_array(old('experiences'))) {
        $rows = [0 => []];
    }

    $numericKeys = array_filter(array_keys($rows), 'is_int');
    $nextKey = $numericKeys ? max($numericKeys) + 1 : 0;
    $firstKey = array_key_first($rows);
@endphp

<!-- Profile Settings -->
<div class="dashboard-header">
    <h3>Profile Settings</h3>
</div>

<!-- Settings List -->
<div class="setting-tab">
    <div class="appointment-tabs">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.profile') }}">Basic Details</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('doctor.experience') }}">Experience</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.education') }}">Education</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.clinics') }}">Clinics</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.hours') }}">Business Hours</a>
            </li>
        </ul>
    </div>
</div>
<!-- /Settings List -->

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Please fix the highlighted fields below. Any new logo you chose must be selected again.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="dashboard-header border-0 mb-0">
    <h3>Experience</h3>
    <ul>
        <li>
            <a href="#" class="btn btn-primary prime-btn" id="addExperience">Add New  Experience</a>
        </li>
    </ul>
</div>

<form action="{{ route('doctor.experience.update') }}" method="POST" enctype="multipart/form-data" id="doctorExperienceForm">
    @csrf

    <div class="accordions experience-infos" id="list-accord">
        @foreach ($rows as $key => $row)
            @include('doctor.dashboard.profile.partials.experience_item', [
                'key' => $key,
                'row' => $row,
                'saved' => is_array($row) && ! empty($row['id']) ? $savedById->get((int) $row['id']) : null,
                'open' => $errors->has("experiences.$key.*") || ($key === $firstKey && ! $errors->any()),
            ])
        @endforeach
    </div>

    <p class="text-muted js-no-experience {{ count($rows) ? 'd-none' : '' }}">
        No experience added. Click "Add New Experience" to add one, or "Save Changes" to keep the list empty.
    </p>

    <div class="modal-btn text-end">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
        <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
    </div>

</form>
<!-- /Profile Settings -->

{{-- Blank entry used by "Add New Experience". __KEY__ is replaced with a fresh number. --}}
<template id="experienceTemplate">
    @include('doctor.dashboard.profile.partials.experience_item', ['key' => '__KEY__', 'row' => [], 'saved' => null, 'open' => true])
</template>

@endsection

@push('scripts')
<script>
    $(function () {
        var list = $('#list-accord');
        var nextKey = {{ $nextKey }};
        var pickerOptions = {
            format: 'DD/MM/YYYY',
            icons: { up: 'fas fa-chevron-up', down: 'fas fa-chevron-down', next: 'fas fa-chevron-right', previous: 'fas fa-chevron-left' }
        };

        // Same wording as DoctorExperience::formatDuration() on the server.
        function durationLabel(start, end) {
            var months = Math.max(0, end.diff(start, 'months'));
            var years = Math.floor(months / 12);
            var parts = [];
            months = months % 12;
            if (years > 0) { parts.push(years + (years === 1 ? ' Year' : ' Years')); }
            if (months > 0 || years === 0) { parts.push(months + (months === 1 ? ' Month' : ' Months')); }
            return parts.join(' ');
        }

        function updateDuration(item) {
            var start = moment(item.find('.js-start-date').val(), 'DD/MM/YYYY', true);
            var current = item.find('.js-current').is(':checked');
            var end = current ? moment().startOf('day') : moment(item.find('.js-end-date').val(), 'DD/MM/YYYY', true);
            item.find('.js-duration').val(start.isValid() && end.isValid() && !end.isBefore(start) ? durationLabel(start, end) : '');
        }

        function toggleEmpty() {
            $('.js-no-experience').toggleClass('d-none', list.children('.js-experience-item').length > 0);
        }

        // Add a new blank entry, open it and close the others.
        $('#addExperience').on('click', function (e) {
            e.preventDefault();
            var html = document.getElementById('experienceTemplate').innerHTML.replace(/__KEY__/g, nextKey++);
            var item = $(html);
            list.find('.accordion-collapse.show').removeClass('show');
            list.find('.accordion-wrap').addClass('collapsed');
            list.append(item);
            item.find('.select').select2({ minimumResultsForSearch: -1, width: '100%' });
            item.find('.datetimepicker').datetimepicker(pickerOptions);
            toggleEmpty();
            item[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // "Delete" in an entry's header: remove it from the page (deleted from the database on save).
        list.on('click', '.js-delete-experience', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (confirm('Remove this experience? It is deleted when you click "Save Changes".')) {
                $(this).closest('.js-experience-item').remove();
                toggleEmpty();
            }
        });

        // "Reset": clear the entry's fields.
        list.on('click', '.js-reset-experience', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-experience-item');
            item.find('input[type=text]:not(.js-duration), textarea').val('');
            item.find('.js-current').prop('checked', false);
            item.find('.js-end-date').prop('disabled', false);
            item.find('select').prop('selectedIndex', 0).trigger('change');
            updateDuration(item);
        });

        // "I Currently Working Here" turns the end date off.
        list.on('change', '.js-current', function () {
            var item = $(this).closest('.js-experience-item');
            var end = item.find('.js-end-date');
            end.prop('disabled', this.checked);
            if (this.checked) { end.val(''); }
            updateDuration(item);
        });

        // Keep "Year of Experience" in step with the dates.
        list.on('dp.change change keyup', '.js-start-date, .js-end-date', function () {
            updateDuration($(this).closest('.js-experience-item'));
        });

        // Hospital logo: preview the chosen file, or mark the current one for removal.
        list.on('change', '.js-logo-input', function () {
            var item = $(this).closest('.js-experience-item');
            var file = this.files && this.files[0];
            if (!file) { return; }
            if (file.size > 4 * 1024 * 1024) {
                alert('Your image should be below 4 MB.');
                this.value = '';
                return;
            }
            item.find('.js-remove-logo-flag').val('0');
            var img = document.createElement('img');
            img.alt = 'Hospital logo';
            img.src = URL.createObjectURL(file);
            item.find('.js-logo-preview').empty().append(img);
        });

        list.on('click', '.js-logo-remove', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-experience-item');
            item.find('.js-logo-input').val('');
            item.find('.js-remove-logo-flag').val('1');
            item.find('.js-logo-preview').html('<i class="fa-solid fa-file-image"></i>');
        });
    });
</script>
@endpush
