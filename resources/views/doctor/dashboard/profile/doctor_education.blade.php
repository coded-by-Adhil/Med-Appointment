@extends('doctor.body.docotor_master')
@section('doctor')

@php
    // Saved entries by id (for logos), and the rows to show: what was typed before a
    // failed save, otherwise what is saved. A doctor with none gets one blank entry.
    $savedById = $doctor->educations->keyBy('id');

    $rows = old('educations');
    if (! is_array($rows)) {
        $rows = $doctor->educations->values()->map(fn ($education) => [
            'id' => $education->id,
            'institution' => $education->institution,
            'course' => $education->course,
            'start_date' => $education->start_date?->format('d/m/Y'),
            'end_date' => $education->end_date?->format('d/m/Y'),
            'description' => $education->description,
        ])->all();
    }
    if (count($rows) === 0 && ! is_array(old('educations'))) {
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
                <a class="nav-link" href="{{ route('doctor.experience') }}">Experience</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('doctor.education') }}">Education</a>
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
    <h3>Education</h3>
    <ul>
        <li>
            <a href="#" class="btn btn-primary prime-btn" id="addEducation">Add New  Education</a>
        </li>
    </ul>
</div>

<form action="{{ route('doctor.education.update') }}" method="POST" enctype="multipart/form-data" id="doctorEducationForm">
    @csrf

    <div class="accordions education-infos" id="list-accord">
        @foreach ($rows as $key => $row)
            @include('doctor.dashboard.profile.partials.education_item', [
                'key' => $key,
                'row' => $row,
                'saved' => is_array($row) && ! empty($row['id']) ? $savedById->get((int) $row['id']) : null,
                'open' => $errors->has("educations.$key.*") || ($key === $firstKey && ! $errors->any()),
            ])
        @endforeach
    </div>

    <p class="text-muted js-no-education {{ count($rows) ? 'd-none' : '' }}">
        No education added. Click "Add New Education" to add one, or "Save Changes" to keep the list empty.
    </p>

    <div class="modal-btn text-end">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
        <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
    </div>

</form>
<!-- /Profile Settings -->

{{-- Blank entry used by "Add New Education". __KEY__ is replaced with a fresh number. --}}
<template id="educationTemplate">
    @include('doctor.dashboard.profile.partials.education_item', ['key' => '__KEY__', 'row' => [], 'saved' => null, 'open' => true])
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

        // Same wording as FormatsDuration::formatDuration() on the server.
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
            var end = moment(item.find('.js-end-date').val(), 'DD/MM/YYYY', true);
            item.find('.js-duration').val(start.isValid() && end.isValid() && !end.isBefore(start) ? durationLabel(start, end) : '');
        }

        function toggleEmpty() {
            $('.js-no-education').toggleClass('d-none', list.children('.js-education-item').length > 0);
        }

        // Add a new blank entry, open it and close the others.
        $('#addEducation').on('click', function (e) {
            e.preventDefault();
            var html = document.getElementById('educationTemplate').innerHTML.replace(/__KEY__/g, nextKey++);
            var item = $(html);
            list.find('.accordion-collapse.show').removeClass('show');
            list.find('.accordion-wrap').addClass('collapsed');
            list.append(item);
            item.find('.datetimepicker').datetimepicker(pickerOptions);
            toggleEmpty();
            item[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // "Delete" in an entry's header: remove it from the page (deleted from the database on save).
        list.on('click', '.js-delete-education', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (confirm('Remove this education? It is deleted when you click "Save Changes".')) {
                $(this).closest('.js-education-item').remove();
                toggleEmpty();
            }
        });

        // "Reset": clear the entry's fields.
        list.on('click', '.js-reset-education', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-education-item');
            item.find('input[type=text], textarea').val('');
        });

        // Keep "No of Years" in step with the dates.
        list.on('dp.change change keyup', '.js-start-date, .js-end-date', function () {
            updateDuration($(this).closest('.js-education-item'));
        });

        // Logo: preview the chosen file, or mark the current one for removal.
        list.on('change', '.js-logo-input', function () {
            var item = $(this).closest('.js-education-item');
            var file = this.files && this.files[0];
            if (!file) { return; }
            if (file.size > 4 * 1024 * 1024) {
                alert('Your image should be below 4 MB.');
                this.value = '';
                return;
            }
            item.find('.js-remove-logo-flag').val('0');
            var img = document.createElement('img');
            img.alt = 'Institution logo';
            img.src = URL.createObjectURL(file);
            item.find('.js-logo-preview').empty().append(img);
        });

        list.on('click', '.js-logo-remove', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-education-item');
            item.find('.js-logo-input').val('');
            item.find('.js-remove-logo-flag').val('1');
            item.find('.js-logo-preview').html('<i class="fa-solid fa-file-image"></i>');
        });
    });
</script>
@endpush
