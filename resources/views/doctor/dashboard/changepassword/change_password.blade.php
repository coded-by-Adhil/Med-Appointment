@extends('doctor.body.docotor_master')
@section('doctor')

<div class="dashboard-header">
    <h3>Change Password</h3>
</div>

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Your password was not changed. Please fix the highlighted fields below.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

{{-- Values are never filled back in after an error: passwords are typed again. --}}
<form action="{{ route('doctor.change.password.update') }}" method="POST" id="doctorPasswordForm">
    @csrf
    <div class="card pass-card">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="input-block input-block-new">
                        <label class="form-label" for="current_password">Old Password <span class="text-danger">*</span></label>
                        <input type="password" id="current_password" name="current_password" required autocomplete="current-password"
                            class="form-control @error('current_password') is-invalid @enderror">
                        @error('current_password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="input-block input-block-new">
                        <label class="form-label" for="password">New Password <span class="text-danger">*</span></label>
                        <div class="pass-group">
                            <input type="password" id="password" name="password" required autocomplete="new-password"
                                class="form-control pass-input @error('password') is-invalid @enderror">
                            <span class="feather-eye-off toggle-password"></span>
                        </div>
                        @error('password')
                            @foreach ($errors->get('password') as $message)
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @endforeach
                        @enderror
                    </div>
                    <div class="input-block input-block-new mb-0">
                        <label class="form-label" for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                        <div class="pass-group">
                            <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password"
                                class="form-control pass-input-sub @error('password_confirmation') is-invalid @enderror">
                            <span class="feather-eye-off toggle-password-sub"></span>
                        </div>
                        @error('password_confirmation')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                        <div class="text-danger small mt-1 d-none js-mismatch">The new password and confirm password do not match.</div>
                    </div>
                    <p class="form-text mt-3 mb-0">After you save, you will be logged out and need to log in again with your new password.</p>
                </div>
            </div>
        </div>
    </div>
    <div class="form-set-button">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-light">Cancel</a>
        <button class="btn btn-primary" type="submit">Save Changes</button>
    </div>
</form>

@endsection

@push('scripts')
<script>
    $(function () {
        var form = $('#doctorPasswordForm');
        var password = $('#password');
        var confirmation = $('#password_confirmation');
        var mismatch = form.find('.js-mismatch');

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
