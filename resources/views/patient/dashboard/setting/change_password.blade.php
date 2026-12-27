@extends('patient.body.patient_master')
@section('patient')

<!-- Change Password -->
{{-- Bootstrap's red error icon would sit on top of the show/hide eye. --}}
<style>#patientPasswordForm .pass-group .form-control.is-invalid { background-image: none; }</style>
<nav class="settings-tab mb-1">
    <ul class="nav nav-tabs-bottom" role="tablist">
        <li class="nav-item" role="presentation">
            <a class="nav-link" href="{{ route('patient.setting') }}">Profile</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link active" href="{{ route('patient.change.password') }}">Change Password</a>
        </li>
    </ul>
</nav>
<div class="card">
    <div class="card-body">
        <div class="border-bottom pb-3 mb-3">
            <h5>Change Password</h5>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                Your password was not changed. Please fix the highlighted fields below.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        {{-- Values are never filled back in after an error: passwords are typed again. --}}
        <form action="{{ route('patient.change.password.update') }}" method="POST" id="patientPasswordForm">
            @csrf
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label" for="current_password">Current Password <span class="text-danger">*</span></label>
                        <div class="pass-group">
                            <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                                class="form-control @error('current_password') is-invalid @enderror">
                            <span class="feather-eye-off toggle-password"></span>
                        </div>
                        @error('current_password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password">New Password <span class="text-danger">*</span></label>
                        <div class="pass-group">
                            <input type="password" id="password" name="password" required autocomplete="new-password"
                                class="form-control @error('password') is-invalid @enderror">
                            <span class="feather-eye-off toggle-password"></span>
                        </div>
                        @foreach ($errors->get('password') as $message)
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @endforeach
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                        <div class="pass-group">
                            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                                class="form-control @error('password_confirmation') is-invalid @enderror">
                            <span class="feather-eye-off toggle-password"></span>
                        </div>
                        @error('password_confirmation')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <div class="text-danger small mt-1 d-none js-mismatch">The new password and confirm password do not match.</div>
                    </div>
                    <p class="form-text">After you save, you will be logged out and need to log in again with your new password.</p>
                </div>
            </div>
            <div class="modal-btn border-top pt-3 text-end">
                <a href="{{ route('patient.setting') }}" class="btn btn-md btn-light rounded-pill">Cancel</a>
                <button type="submit" class="btn btn-md btn-primary-gradient rounded-pill">Save Changes</button>
            </div>
        </form>
    </div>
</div>
<!-- /Change Password -->

@endsection

@push('scripts')
<script>
    $(function () {
        var form = $('#patientPasswordForm');
        var password = $('#password');
        var confirmation = $('#password_confirmation');
        var mismatch = form.find('.js-mismatch');

        // The theme's eye icon reveals several fields at once; make each one control only its own.
        $(document).off('click', '.toggle-password').on('click', '.toggle-password', function () {
            var input = $(this).siblings('input');
            var show = input.attr('type') === 'password';
            input.attr('type', show ? 'text' : 'password');
            $(this).toggleClass('feather-eye', show).toggleClass('feather-eye-off', !show);
        });

        // Quick check in the browser; the server checks again.
        function passwordsMatch() {
            return confirmation.val() === '' || password.val() === confirmation.val();
        }

        confirmation.add(password).on('input', function () {
            if (passwordsMatch()) {
                mismatch.addClass('d-none');
                confirmation.removeClass('is-invalid');
            }
        });

        form.on('submit', function (e) {
            if (!passwordsMatch()) {
                e.preventDefault();
                mismatch.removeClass('d-none');
                confirmation.addClass('is-invalid').trigger('focus');
            }
        });
    });
</script>
@endpush
