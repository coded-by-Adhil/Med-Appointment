@extends('doctor.body.docotor_master')
@section('doctor')

@php
    // On a failed save show what the doctor typed; otherwise show what is saved.
    $languageList = old('languages', $doctor->languages->pluck('language')->all());
    $languagesValue = implode(',', is_array($languageList) ? $languageList : [$languageList]);

    $membershipRows = old('memberships', $doctor->memberships
        ->map(fn ($membership) => ['title' => $membership->title, 'about' => $membership->about])
        ->all());
    $membershipRows = is_array($membershipRows) ? array_values($membershipRows) : [];
    if (count($membershipRows) === 0) {
        $membershipRows = [['title' => '', 'about' => '']];
    }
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
                <a class="nav-link active" href="{{ route('doctor.profile') }}">Basic Details</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.experience') }}">Experience</a>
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
        Please fix the highlighted fields below.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="setting-title">
    <h5>Profile</h5>
</div>

<form action="{{ route('doctor.profile.update') }}" method="POST" enctype="multipart/form-data" id="doctorProfileForm">
    @csrf

    <div class="setting-card">
        <div class="change-avatar img-upload">
            <div class="profile-img" id="doctorPhotoPreview">
                @if ($doctor->profilePhotoUrl())
                    <img src="{{ $doctor->profilePhotoUrl() }}" alt="Profile image">
                @else
                    <i class="fa-solid fa-file-image"></i>
                @endif
            </div>
            <div class="upload-img">
                <h5>Profile Image</h5>
                <div class="imgs-load d-flex align-items-center">
                    <div class="change-photo">
                        Upload New
                        <input type="file" name="photo" class="upload" id="doctorPhotoInput" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    </div>
                    <a href="#" class="upload-remove" id="doctorPhotoRemove">Remove</a>
                    <input type="hidden" name="remove_photo" value="0" id="doctorRemovePhoto">
                </div>
                <p class="form-text">Your Image should Below 4 MB, Accepted format jpg, png, webp</p>
                @error('photo')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
    <div class="setting-title">
        <h5>Information</h5>
    </div>
    <div class="setting-card">
        <div class="row">
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
                    <input type="text" name="first_name" id="first_name" maxlength="100" required
                        class="form-control @error('first_name') is-invalid @enderror"
                        value="{{ old('first_name', $doctor->first_name) }}">
                    @error('first_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label" for="last_name">Last Name <span class="text-danger">*</span></label>
                    <input type="text" name="last_name" id="last_name" maxlength="100" required
                        class="form-control @error('last_name') is-invalid @enderror"
                        value="{{ old('last_name', $doctor->last_name) }}">
                    @error('last_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label" for="display_name">Display Name <span class="text-danger">*</span></label>
                    <input type="text" name="display_name" id="display_name" maxlength="150" required
                        class="form-control @error('display_name') is-invalid @enderror"
                        value="{{ old('display_name', $doctor->display_name) }}">
                    @error('display_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label" for="designation">Designation <span class="text-danger">*</span></label>
                    <input type="text" name="designation" id="designation" maxlength="255" required
                        class="form-control @error('designation') is-invalid @enderror"
                        value="{{ old('designation', $doctor->designation) }}">
                    @error('designation')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    {{-- Not id="phone": the theme's script.js starts a phone plugin (not loaded here) on #phone. --}}
                    <label class="form-label" for="doctor_phone">Phone Numbers <span class="text-danger">*</span></label>
                    <input type="tel" name="phone" id="doctor_phone" maxlength="20" required
                        class="form-control @error('phone') is-invalid @enderror"
                        value="{{ old('phone', $doctor->phone) }}">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                    <input type="email" name="email" id="email" maxlength="255" required
                        class="form-control @error('email') is-invalid @enderror"
                        value="{{ old('email', $doctor->email) }}">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-wrap">
                    <label class="form-label" for="inputBox3">Known Languages <span class="text-danger">*</span></label>
                    <div class="input-block input-block-new mb-0">
                        <input class="input-tags form-control" id="inputBox3" type="text" data-role="tagsinput" placeholder="Type New" name="languages" value="{{ $languagesValue }}">
                    </div>
                    <p class="form-text mb-0">Type a language and press Enter or comma.</p>
                    @error('languages')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                    @error('languages.*')
                        <div class="text-danger small">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>
    </div>
    <div class="setting-title">
        <h5>Memberships</h5>
    </div>
    <div class="setting-card">
        @error('memberships')
            <div class="text-danger small mb-2">{{ $message }}</div>
        @enderror
        <div class="add-info membership-infos" id="membershipRows">
            @foreach ($membershipRows as $i => $row)
                <div class="row membership-content">
                    <div class="col-lg-3 col-md-6">
                        <div class="form-wrap">
                            <label class="form-label">Title <span class="text-danger">*</span></label>
                            <input type="text" name="memberships[{{ $i }}][title]" maxlength="150" placeholder="Add Title"
                                class="form-control @error("memberships.$i.title") is-invalid @enderror"
                                value="{{ is_array($row) ? ($row['title'] ?? '') : '' }}">
                            @error("memberships.$i.title")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-9 col-md-6">
                        <div class="d-flex align-items-center">
                            <div class="form-wrap w-100">
                                <label class="form-label">About Membership</label>
                                <input type="text" name="memberships[{{ $i }}][about]" maxlength="500"
                                    class="form-control @error("memberships.$i.about") is-invalid @enderror"
                                    value="{{ is_array($row) ? ($row['about'] ?? '') : '' }}">
                                @error("memberships.$i.about")
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="form-wrap ms-2">
                                <label class="col-form-label d-block">&nbsp;</label>
                                <a href="javascript:void(0);" class="trash-icon trash">Delete</a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="text-end">
            <a href="#" class="more-item" id="addMembership">Add New</a>
        </div>
    </div>

    <div class="modal-btn text-end">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
        <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
    </div>

</form>
<!-- /Profile Settings -->

{{-- Blank membership row used by "Add New". __INDEX__ is replaced with a fresh number. --}}
<template id="membershipTemplate">
    <div class="row membership-content">
        <div class="col-lg-3 col-md-6">
            <div class="form-wrap">
                <label class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" name="memberships[__INDEX__][title]" maxlength="150" class="form-control" placeholder="Add Title">
            </div>
        </div>
        <div class="col-lg-9 col-md-6">
            <div class="d-flex align-items-center">
                <div class="form-wrap w-100">
                    <label class="form-label">About Membership</label>
                    <input type="text" name="memberships[__INDEX__][about]" maxlength="500" class="form-control">
                </div>
                <div class="form-wrap ms-2">
                    <label class="col-form-label d-block">&nbsp;</label>
                    <a href="javascript:void(0);" class="trash-icon trash">Delete</a>
                </div>
            </div>
        </div>
    </div>
</template>

@endsection

@push('scripts')
<script>
    (function () {
        // Memberships: "Add New" appends a blank row ("Delete" is handled by profile-settings.js).
        var nextIndex = {{ count($membershipRows) }};
        document.getElementById('addMembership').addEventListener('click', function (e) {
            e.preventDefault();
            var html = document.getElementById('membershipTemplate').innerHTML.replace(/__INDEX__/g, nextIndex++);
            document.getElementById('membershipRows').insertAdjacentHTML('beforeend', html);
        });

        // Profile image: preview the chosen file, or mark the current one for removal.
        var input = document.getElementById('doctorPhotoInput');
        var preview = document.getElementById('doctorPhotoPreview');
        var removeFlag = document.getElementById('doctorRemovePhoto');
        var maxBytes = 4 * 1024 * 1024;

        input.addEventListener('change', function () {
            var file = input.files && input.files[0];
            if (!file) {
                return;
            }
            if (file.size > maxBytes) {
                alert('Your image should be below 4 MB.');
                input.value = '';
                return;
            }
            removeFlag.value = '0';
            var img = document.createElement('img');
            img.alt = 'Profile image';
            img.src = URL.createObjectURL(file);
            preview.replaceChildren(img);
        });

        document.getElementById('doctorPhotoRemove').addEventListener('click', function (e) {
            e.preventDefault();
            input.value = '';
            removeFlag.value = '1';
            preview.innerHTML = '<i class="fa-solid fa-file-image"></i>';
        });
    })();
</script>
@endpush
