@extends('doctor.body.docotor_master')
@section('doctor')

@php
    // Saved clinics by id (for logos and photos), and the rows to show: what was typed
    // before a failed save, otherwise what is saved. A doctor with none gets one blank clinic.
    $savedById = $doctor->clinics->keyBy('id');

    $rows = old('clinics');
    if (! is_array($rows)) {
        $rows = $doctor->clinics->values()->map(fn ($clinic) => [
            'id' => $clinic->id,
            'name' => $clinic->name,
            'location' => $clinic->location,
            'address' => $clinic->address,
        ])->all();
    }
    if (count($rows) === 0 && ! is_array(old('clinics'))) {
        $rows = [0 => []];
    }

    $numericKeys = array_filter(array_keys($rows), 'is_int');
    $nextKey = $numericKeys ? max($numericKeys) + 1 : 0;
    $firstKey = array_key_first($rows);

    // What this server accepts in one save (php.ini), so the page can warn before sending.
    $toBytes = function (string $value): int {
        $number = (int) $value;
        return match (strtoupper(substr(trim($value), -1))) {
            'G' => $number * 1024 ** 3,
            'M' => $number * 1024 ** 2,
            'K' => $number * 1024,
            default => $number,
        };
    };
    $maxFiles = (int) ini_get('max_file_uploads') ?: 20;
    $maxPostBytes = $toBytes((string) ini_get('post_max_size')) ?: 8 * 1024 ** 2;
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
                <a class="nav-link" href="{{ route('doctor.education') }}">Education</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('doctor.clinics') }}">Clinics</a>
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
        Please fix the highlighted fields below. Any new logo or photos you chose must be selected again.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="dashboard-header border-0 mb-0">
    <h3>Clinics</h3>
    <ul>
        <li>
            <a href="#" class="btn btn-primary prime-btn" id="addClinic">Add New Clinic</a>
        </li>
    </ul>
</div>

<form action="{{ route('doctor.clinics.update') }}" method="POST" enctype="multipart/form-data" id="doctorClinicsForm">
    @csrf

    <div class="accordions clinic-infos" id="list-accord">
        @foreach ($rows as $key => $row)
            @include('doctor.dashboard.profile.partials.clinic_item', [
                'key' => $key,
                'row' => $row,
                'saved' => is_array($row) && ! empty($row['id']) ? $savedById->get((int) $row['id']) : null,
                'open' => $errors->has("clinics.$key.*") || ($key === $firstKey && ! $errors->any()),
            ])
        @endforeach
    </div>

    <p class="text-muted js-no-clinic {{ count($rows) ? 'd-none' : '' }}">
        No clinic added. Click "Add New Clinic" to add one, or "Save Changes" to keep the list empty.
    </p>

    <div class="modal-btn text-end">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
        <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
    </div>

</form>
<!-- /Profile Settings -->

{{-- Blank clinic used by "Add New Clinic". __KEY__ is replaced with a fresh number. --}}
<template id="clinicTemplate">
    @include('doctor.dashboard.profile.partials.clinic_item', ['key' => '__KEY__', 'row' => [], 'saved' => null, 'open' => true])
</template>

@endsection

@push('scripts')
<script>
    $(function () {
        var list = $('#list-accord');
        var nextKey = {{ $nextKey }};
        var MAX_IMAGES = {{ \App\Models\DoctorClinic::MAX_IMAGES }};
        var MAX_FILE_BYTES = 4 * 1024 * 1024;
        var MAX_FILES = {{ $maxFiles }};
        var MAX_POST_BYTES = {{ $maxPostBytes }};
        var ALLOWED_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

        function toggleEmpty() {
            $('.js-no-clinic').toggleClass('d-none', list.children('.js-clinic-item').length > 0);
        }

        // New photos chosen for a clinic are kept in a DataTransfer, so choosing more
        // adds to them (instead of replacing them) and single photos can be removed.
        function galleryFiles(item) {
            if (!item.data('files')) { item.data('files', new DataTransfer()); }
            return item.data('files');
        }

        function setGalleryFiles(item, files) {
            var dt = new DataTransfer();
            files.forEach(function (file) { dt.items.add(file); });
            item.data('files', dt);
            item.find('.js-gallery-input')[0].files = dt.files;
            renderNewPhotos(item);
        }

        function renderNewPhotos(item) {
            var gallery = item.find('.js-gallery');
            gallery.find('.js-new-image').each(function () { URL.revokeObjectURL($(this).find('img').attr('src')); }).remove();
            Array.from(galleryFiles(item).files).forEach(function (file, index) {
                var box = $('<div class="view-img js-new-image"><img alt="New clinic photo"><a href="#" class="js-remove-new-image">Remove</a></div>');
                box.find('img').attr('src', URL.createObjectURL(file));
                box.find('a').attr('data-index', index);
                gallery.append(box);
            });
        }

        // Add a new blank clinic, open it and close the others.
        $('#addClinic').on('click', function (e) {
            e.preventDefault();
            var html = document.getElementById('clinicTemplate').innerHTML.replace(/__KEY__/g, nextKey++);
            var item = $(html);
            list.find('.accordion-collapse.show').removeClass('show');
            list.find('.accordion-wrap').addClass('collapsed');
            list.append(item);
            toggleEmpty();
            item[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
        });

        // "Delete" in a clinic's header: remove it from the page (deleted from the database on save).
        list.on('click', '.js-delete-clinic', function (e) {
            e.preventDefault();
            e.stopPropagation();
            if (confirm('Remove this clinic and its photos? It is deleted when you click "Save Changes".')) {
                $(this).closest('.js-clinic-item').remove();
                toggleEmpty();
            }
        });

        // "Reset": clear the clinic's text fields.
        list.on('click', '.js-reset-clinic', function (e) {
            e.preventDefault();
            $(this).closest('.js-clinic-item').find('input[type=text]').val('');
        });

        // Gallery: add the chosen photos to the ones already chosen.
        list.on('change', '.js-gallery-input', function () {
            var item = $(this).closest('.js-clinic-item');
            var files = Array.from(galleryFiles(item).files);
            var problems = [];
            var sameFile = function (a, b) { return a.name === b.name && a.size === b.size && a.lastModified === b.lastModified; };

            Array.from(this.files).forEach(function (file) {
                if (files.some(function (chosen) { return sameFile(chosen, file); })) {
                    return; // already chosen
                }
                if (ALLOWED_TYPES.indexOf(file.type) === -1) {
                    problems.push(file.name + ': must be a jpg, png or webp image.');
                } else if (file.size > MAX_FILE_BYTES) {
                    problems.push(file.name + ': must be below 4 MB.');
                } else if (item.find('.js-saved-image').length + files.length >= MAX_IMAGES) {
                    problems.push(file.name + ': a clinic can have at most ' + MAX_IMAGES + ' photos.');
                } else {
                    files.push(file);
                }
            });

            setGalleryFiles(item, files);
            if (problems.length) { alert('Some photos were not added:\n' + problems.join('\n')); }
        });

        list.on('click', '.js-remove-new-image', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-clinic-item');
            var index = parseInt($(this).attr('data-index'), 10);
            setGalleryFiles(item, Array.from(galleryFiles(item).files).filter(function (file, i) { return i !== index; }));
        });

        // A saved photo is marked for removal and deleted when the clinic is saved.
        list.on('click', '.js-remove-saved-image', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-clinic-item');
            var key = item.find('.js-gallery-input').attr('name').replace(/\[gallery\]\[\]$/, '');
            $('<input type="hidden">').attr('name', key + '[remove_images][]').val($(this).attr('data-id'))
                .appendTo(item.find('.js-removed-images'));
            $(this).closest('.js-saved-image').remove();
        });

        // Logo: preview the chosen file, or mark the current one for removal.
        list.on('change', '.js-logo-input', function () {
            var item = $(this).closest('.js-clinic-item');
            var file = this.files && this.files[0];
            if (!file) { return; }
            if (file.size > MAX_FILE_BYTES) {
                alert('Your image should be below 4 MB.');
                this.value = '';
                return;
            }
            item.find('.js-remove-logo-flag').val('0');
            var img = document.createElement('img');
            img.alt = 'Clinic logo';
            img.src = URL.createObjectURL(file);
            item.find('.js-logo-preview').empty().append(img);
        });

        list.on('click', '.js-logo-remove', function (e) {
            e.preventDefault();
            var item = $(this).closest('.js-clinic-item');
            item.find('.js-logo-input').val('');
            item.find('.js-remove-logo-flag').val('1');
            item.find('.js-logo-preview').html('<i class="fa-solid fa-file-image"></i>');
        });

        // The server only accepts so many files and bytes in one save: check before sending.
        $('#doctorClinicsForm').on('submit', function (e) {
            var count = 0;
            var bytes = 0;
            $(this).find('input[type=file]').each(function () {
                Array.from(this.files || []).forEach(function (file) { count++; bytes += file.size; });
            });
            if (count > MAX_FILES || bytes > MAX_POST_BYTES * 0.95) {
                e.preventDefault();
                alert('You chose ' + count + ' new files (' + (bytes / 1024 / 1024).toFixed(1) + ' MB). One save can send at most '
                    + MAX_FILES + ' files and ' + Math.floor(MAX_POST_BYTES * 0.95 / 1024 / 1024) + ' MB.\n'
                    + 'Please save some photos now and add the rest after.');
            }
        });
    });
</script>
@endpush
