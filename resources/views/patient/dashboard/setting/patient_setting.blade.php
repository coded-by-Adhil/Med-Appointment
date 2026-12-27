@extends('patient.body.patient_master')
@section('patient')

<nav class="settings-tab mb-1">
    <ul class="nav nav-tabs-bottom" role="tablist">
            <li class="nav-item" role="presentation">
            <a class="nav-link active" href="{{ route('patient.setting') }}">Profile</a>
            </li>
            <li class="nav-item" role="presentation">
            <a class="nav-link" href="{{ route('patient.change.password') }}">Change Password</a>
            </li>
             
            
    </ul>
</nav>
<div class="card">
    <div class="card-body">
        <div class="border-bottom pb-3 mb-3">
            <h5>Profile Settings</h5>
        </div>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Your profile was not saved. Please fix the highlighted fields below.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <form action="{{ route('patient.setting.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="setting-card">
                <label class="form-label mb-2">Profile Photo</label>
                <div class="change-avatar img-upload">
                    <div class="profile-img">
                        <i class="fa-solid fa-file-image @if ($patient->profile_photo) d-none @endif" id="patientPhotoIcon"></i>
                        <img src="{{ $patient->profilePhotoUrl() }}" alt="Profile photo" id="patientPhotoPreview"
                            class="w-100 h-100 object-fit-cover @unless ($patient->profile_photo) d-none @endunless">
                    </div>
                    <div class="upload-img">
                        <div class="imgs-load d-flex align-items-center">
                            <div class="change-photo">
                                Upload New 
                                <input type="file" name="photo" class="upload" id="patientPhotoInput" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                            </div>
                            <a href="#" class="upload-remove" id="patientPhotoRemove">Remove</a>
                            <input type="hidden" name="remove_photo" value="0" id="patientRemovePhoto">
                        </div>
                        <p>Your image should be below 4 MB. Accepted formats: jpg, png, webp.</p>
                        <div class="text-danger small" id="patientPhotoError">@error('photo'){{ $message }}@enderror</div>
                    </div>			
                </div>			
            </div>
            <div class="setting-title">
                <h6>Information</h6>
            </div>
            <div class="setting-card">
                <div class="row">
                    <div class="col-lg-4 col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
                            <input type="text" maxlength="100" id="first_name" name="first_name" value="{{ old('first_name', $patient->first_name) }}" required
                                class="form-control @error('first_name') is-invalid @enderror">
                            @error('first_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="last_name">Last Name <span class="text-danger">*</span></label>
                            <input type="text" maxlength="100" id="last_name" name="last_name" value="{{ old('last_name', $patient->last_name) }}" required
                                class="form-control @error('last_name') is-invalid @enderror">
                            @error('last_name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                            <div class="form-icon">
                                <input type="text" placeholder="dd/mm/yyyy" autocomplete="off" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth', $patient->date_of_birth?->format('d/m/Y')) }}" required
                                class="form-control datetimepicker @error('date_of_birth') is-invalid @enderror">
                                <span class="icon"><i class="isax isax-calendar-1"></i></span>
                            </div>
                            @error('date_of_birth')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="patient_phone">Phone Number <span class="text-danger">*</span></label>
                            <input type="text" maxlength="20" id="patient_phone" name="phone" value="{{ old('phone', $patient->phone) }}" required
                                class="form-control @error('phone') is-invalid @enderror">
                            @error('phone')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="email">Email Address <span class="text-danger">*</span></label>
                            <input type="email" maxlength="255" id="email" name="email" value="{{ old('email', $patient->email) }}" required
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="blood_group">Blood Group <span class="text-danger">*</span></label>
                            <select class="select" id="blood_group" name="blood_group" required>
                                <option value="">Select</option>
                                @foreach ($bloodGroups as $group)
                                    <option value="{{ $group }}" @selected(old('blood_group', $patient->blood_group) === $group)>{{ $group }}</option>
                                @endforeach
                            </select>
                            @error('blood_group')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="setting-title">
                <h6>Address</h6>
            </div>
            <div class="setting-card">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label class="form-label" for="address">Address <span class="text-danger">*</span></label>
                            <input type="text" maxlength="255" id="address" name="address" value="{{ old('address', $patient->address) }}" required
                                class="form-control @error('address') is-invalid @enderror">
                            @error('address')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="city">City <span class="text-danger">*</span></label>
                            <input type="text" maxlength="100" id="city" name="city" value="{{ old('city', $patient->city) }}" required
                                class="form-control @error('city') is-invalid @enderror">
                            @error('city')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="state">State <span class="text-danger">*</span></label>
                            <input type="text" maxlength="100" id="state" name="state" value="{{ old('state', $patient->state) }}" required
                                class="form-control @error('state') is-invalid @enderror">
                            @error('state')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="country">Country <span class="text-danger">*</span></label>
                            <input type="text" maxlength="100" id="country" name="country" value="{{ old('country', $patient->country) }}" required
                                class="form-control @error('country') is-invalid @enderror">
                            @error('country')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label class="form-label" for="pincode">Pincode <span class="text-danger">*</span></label>
                            <input type="text" maxlength="10" id="pincode" name="pincode" value="{{ old('pincode', $patient->pincode) }}" required
                                class="form-control @error('pincode') is-invalid @enderror">
                            @error('pincode')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-btn text-end">
                <a href="{{ route('patient.setting') }}" class="btn btn-md btn-light rounded-pill">Cancel</a>
                <button type="submit" class="btn btn-md btn-primary-gradient rounded-pill">Save Changes</button>
            </div>
        </form>
    </div>
</div>

@endsection

@push('scripts')
<script>
    $(function () {
        var input = $('#patientPhotoInput');
        var preview = $('#patientPhotoPreview');
        var icon = $('#patientPhotoIcon');
        var remove = $('#patientRemovePhoto');
        var error = $('#patientPhotoError');

        function show(url) {
            preview.attr('src', url || '').toggleClass('d-none', !url);
            icon.toggleClass('d-none', !!url);
        }

        input.on('change', function () {
            var file = this.files[0];
            error.text('');
            if (!file) {
                return;
            }
            // Quick check in the browser; the server checks again.
            if (['image/jpeg', 'image/png', 'image/webp'].indexOf(file.type) === -1 || file.size > 4 * 1024 * 1024) {
                error.text('Choose a jpg, png or webp image below 4 MB.');
                this.value = '';
                return;
            }
            remove.val('0');
            show(URL.createObjectURL(file));
        });

        $('#patientPhotoRemove').on('click', function (e) {
            e.preventDefault();
            input.val('');
            error.text('');
            remove.val('1');
            show(null);
        });
    });
</script>
@endpush

