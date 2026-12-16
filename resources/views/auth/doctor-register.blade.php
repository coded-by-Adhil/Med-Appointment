@extends('frontend.home_master')
@section('home')

<!-- Page Content -->
<div class="content">
	<div class="container-fluid">

		<div class="row">
			<div class="col-md-8 offset-md-2">

				<!-- Register Content -->
				<div class="account-content">
					<div class="row align-items-center justify-content-center">
						<div class="col-md-7 col-lg-6 login-left">
							<img src="{{ asset('backend/assets/img/login-banner.png') }}" class="img-fluid" alt="Doccure Doctor Register">
						</div>
						<div class="col-md-12 col-lg-6 login-right">
							<div class="login-header">
								<h3>Doctor Register <a href="{{ route('register') }}">Not a Doctor?</a></h3>
							</div>

							<form method="POST" action="{{ route('doctor.register') }}">
								@csrf

								<div class="mb-3">
									<label class="form-label" for="name">Name</label>
									<input type="text" id="name" name="name" value="{{ old('name') }}"
										class="form-control @error('name') is-invalid @enderror"
										required autofocus autocomplete="name">
									@error('name')
										<div class="invalid-feedback d-block">{{ $message }}</div>
									@enderror
								</div>

								<div class="mb-3">
									<label class="form-label" for="email">E-mail</label>
									<input type="email" id="email" name="email" value="{{ old('email') }}"
										class="form-control @error('email') is-invalid @enderror"
										required autocomplete="username">
									@error('email')
										<div class="invalid-feedback d-block">{{ $message }}</div>
									@enderror
								</div>

								<div class="mb-3">
									<label class="form-label" for="doctor-phone">Phone</label>
									<input type="tel" id="doctor-phone" name="phone" value="{{ old('phone') }}"
										class="form-control @error('phone') is-invalid @enderror"
										required autocomplete="tel">
									@error('phone')
										<div class="invalid-feedback d-block">{{ $message }}</div>
									@enderror
								</div>

								<div class="mb-3">
									<div class="form-group-flex">
										<label class="form-label" for="password">Create Password</label>
									</div>
									<div class="pass-group">
										<input type="password" id="password" name="password"
											class="form-control pass-input @error('password') is-invalid @enderror"
											required autocomplete="new-password">
										<span class="feather-eye-off toggle-password"></span>
									</div>
									@error('password')
										<div class="invalid-feedback d-block">{{ $message }}</div>
									@enderror
								</div>

								<div class="mb-3">
									<button class="btn btn-primary-gradient w-100" type="submit">Sign Up</button>
								</div>

								<div class="account-signup">
									<p>Already have account? <a href="{{ route('login') }}">Sign In</a></p>
								</div>
							</form>
						</div>
					</div>
				</div>
				<!-- /Register Content -->

			</div>
		</div>

	</div>
</div>
<!-- /Page Content -->

@endsection
