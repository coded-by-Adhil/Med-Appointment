@extends('doctor.body.docotor_master')
@section('doctor')

{{-- Doctor Profile Settings: part 2 (form design). Saving the form comes in the next part. --}}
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
            {{-- These settings pages are not built yet. --}}
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.experience') }}">Experience</a>            
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.education') }}">Education</a>            
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.clinics') }}">Clinics</a>            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.hours') }}">Business Hours</a>            </li>
        </ul>
    </div>
</div>
<!-- /Settings List -->

<div class="setting-title">
    <h5>Profile</h5>
</div>

<form action="#">
    <div class="setting-card">
        <div class="change-avatar img-upload">
            <div class="profile-img">
                <i class="fa-solid fa-file-image"></i>
            </div>
            <div class="upload-img">
                <h5>Profile Image</h5>
                <div class="imgs-load d-flex align-items-center">
                    <div class="change-photo">
                        Upload New
                        <input type="file" class="upload">
                    </div>
                    <a href="#" class="upload-remove">Remove</a>
                </div>
                <p class="form-text">Your Image should Below 4 MB, Accepted format jpg,png,svg</p>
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
                    <label class="form-label">First Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label">Last Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label">Display Name <span class="text-danger">*</span></label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label">Designation <span class="text-danger">*</span></label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label">Phone Numbers <span class="text-danger">*</span></label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="form-wrap">
                    <label class="form-label">Email Address <span class="text-danger">*</span></label>
                    <input type="text" class="form-control">
                </div>
            </div>
            <div class="col-lg-12">
                <div class="form-wrap">
                    <label class="form-label">Known Languages <span class="text-danger">*</span></label>
                    <div class="input-block input-block-new mb-0">
                        <input class="input-tags form-control" id="inputBox3" type="text" data-role="tagsinput" placeholder="Type New" name="Label" value="English German,Portugese">
                        <a href="#" class="input-text save-btn">Save</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="setting-title">
        <h5>Memberships</h5>
    </div>
    <div class="setting-card">
        <div class="add-info membership-infos">
            <div class="row membership-content">
                <div class="col-lg-3 col-md-6">
                    <div class="form-wrap">
                        <label class="form-label">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" placeholder="Add Title">
                    </div>
                </div>
                <div class="col-lg-9 col-md-6">
                    <div class="d-flex align-items-center">
                        <div class="form-wrap w-100">
                            <label class="form-label">About Membership</label>
                            <input type="text" class="form-control">
                        </div>
                        <div class="form-wrap ms-2">
                            <label class="col-form-label d-block">&nbsp;</label>
                            <a href="javascript:void(0);" class="trash-icon trash">Delete</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-end">
            <a href="#" class="add-membership-info more-item">Add New</a>
        </div>
    </div>

    <div class="modal-btn text-end">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
        <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
    </div>

</form>
<!-- /Profile Settings -->

@endsection
