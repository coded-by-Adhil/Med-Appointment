<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<title>Patient Signup | Doccure</title>

		<!-- Favicon -->
		<link rel="shortcut icon" href="{{ asset('backend/assets/img/favicon.png') }}" type="image/x-icon">
		<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('backend/assets/img/apple-touch-icon.png') }}">

		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap.min.css') }}">

		<!-- Fontawesome CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/fontawesome/css/all.min.css') }}">

		<!-- Iconsax CSS-->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/iconsax.css') }}">

		<!-- Feathericon CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/feather.css') }}">

		<!-- Main CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/custom.css') }}">
	</head>
	<body class="login-body">

		<!-- Main Wrapper -->
		<div class="main-wrapper">

			<!-- Page Content -->
			<div class="login-content-info">
				<div class="container">

					<!-- Patient Signup -->
					<div class="row justify-content-center">
						<div class="col-lg-5 col-md-6">
							<div class="account-content">
								<div class="account-info">
									<div class="login-title">
										<h3>Patient Signup</h3>
										<p class="mb-0">Enter your credentials &amp; create your account</p>
									</div>

									<form method="POST" action="{{ route('register') }}">
										@csrf

										<div class="mb-3">
											<label class="form-label" for="patient-phone">Phone</label>
											<input type="tel" id="patient-phone" name="phone" value="{{ old('phone') }}"
												class="form-control form-control-lg @error('phone') is-invalid @enderror"
												required autofocus autocomplete="tel">
											@error('phone')
												<div class="invalid-feedback d-block">{{ $message }}</div>
											@enderror
										</div>

										<div class="mb-3">
											<label class="form-label" for="first_name">First Name</label>
											<input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
												class="form-control @error('first_name') is-invalid @enderror"
												required autocomplete="given-name">
											@error('first_name')
												<div class="invalid-feedback d-block">{{ $message }}</div>
											@enderror
										</div>

										<div class="mb-3">
											<label class="form-label" for="last_name">Last Name</label>
											<input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
												class="form-control @error('last_name') is-invalid @enderror"
												required autocomplete="family-name">
											@error('last_name')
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
											<label class="form-label" for="password">Password</label>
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
											<label class="form-label" for="password_confirmation">Confirm Password</label>
											<input type="password" id="password_confirmation" name="password_confirmation"
												class="form-control" required autocomplete="new-password">
										</div>

										<div class="mb-3 form-check-box terms-check-box">
											<div class="form-group-flex">
												<div class="form-check mb-0">
													<input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox"
														id="terms" name="terms" value="1" @checked(old('terms'))>
													<label class="form-check-label" for="terms">
														I have read and agree to Doccure’s <a href="javascript:void(0);">Terms of Service</a> and <a href="javascript:void(0);">Privacy Policy.</a>
													</label>
												</div>
											</div>
											@error('terms')
												<div class="invalid-feedback d-block">{{ $message }}</div>
											@enderror
										</div>

										<div class="mb-3">
											<button class="btn btn-primary-gradient btn-xl w-100" type="submit">Register Now</button>
										</div>

										<div class="account-signup">
											<p>Already have account? <a href="{{ route('login') }}">Sign In</a></p>
											<p>Are you a doctor? <a href="{{ route('doctor.register') }}">Register as a doctor</a></p>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
					<!-- /Patient Signup -->

				</div>
			</div>
			<!-- /Page Content -->

			<!-- Cursor -->
			<div class="mouse-cursor cursor-outer"></div>
			<div class="mouse-cursor cursor-inner"></div>
			<!-- /Cursor -->

		</div>
		<!-- /Main Wrapper -->

		<!-- jQuery -->
		<script src="{{ asset('backend/assets/js/jquery-3.7.1.min.js') }}"></script>

		<!-- Bootstrap Bundle JS -->
		<script src="{{ asset('backend/assets/js/bootstrap.bundle.min.js') }}"></script>

		<!-- Feather Icon JS -->
		<script src="{{ asset('backend/assets/js/feather.min.js') }}"></script>

		<!-- Custom JS -->
		<script src="{{ asset('backend/assets/js/script.js') }}"></script>

	</body>
</html>
