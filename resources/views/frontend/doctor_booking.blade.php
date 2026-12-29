<!DOCTYPE html>
<html lang="en">
	<head>

		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width, initial-scale=1" >
		<meta name="description" content="The responsive professional Doccure template offers many features, like scheduling appointments with  top doctors, clinics, and hospitals via voice, video call & chat.">
		<meta name="keywords" content="practo clone, doccure, doctor appointment, Practo clone html template, doctor booking template">
		<meta name="author" content="Practo Clone HTML Template - Doctor Booking Template">
		<meta property="og:url" content="https://doccure.dreamstechnologies.com/html/">
		<meta property="og:type" content="website">
		<meta property="og:title" content="Doctors Appointment HTML Website Templates | Doccure">
		<meta property="og:description" content="The responsive professional Doccure template offers many features, like scheduling appointments with  top doctors, clinics, and hospitals via voice, video call & chat.">
		<meta property="og:image" content="assets/img/preview-banner.jpg">
		<meta name="twitter:card" content="summary_large_image">
		<meta property="twitter:domain" content="https://doccure.dreamstechnologies.com/html/">
		<meta property="twitter:url" content="https://doccure.dreamstechnologies.com/html/">
		<meta name="twitter:title" content="Doctors Appointment HTML Website Templates | Doccure">
		<meta name="twitter:description" content="The responsive professional Doccure template offers many features, like scheduling appointments with  top doctors, clinics, and hospitals via voice, video call & chat.">
		<meta name="twitter:image" content="{{ asset('backend/assets/img/preview-banner.jpg') }}">
		<title>Book Appointment | Doccure</title>
		
		<!-- Favicon -->
		<link rel="shortcut icon" href="{{ asset('backend/assets/img/favicon.png') }}" type="image/x-icon">

		<!-- Apple Touch Icon -->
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

		<!-- Datetimepicker CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap-datetimepicker.min.css') }}">

		<!-- select CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/select2/css/select2.min.css') }}">

		<!-- Main CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/custom.css') }}">

	</head>		
	<body>

		<!-- Main Wrapper -->
		<div class="main-wrapper">
					
			<!-- Header -->
<header class="header header-custom header-fixed inner-header relative">
    <div class="container">
        <nav class="navbar navbar-expand-lg header-nav">
            <div class="navbar-header">
                <a href="{{ url('/') }}" class="navbar-brand logo">
                    <img src="{{ asset('backend/assets/img/logo.svg') }}" class="img-fluid" alt="Logo">
                </a>
            </div>
            <a href="{{ route('dashboard') }}" class="btn btn-md btn-primary-gradient rounded-pill">My Dashboard</a>
        </nav>
    </div>
</header>
<!-- /Header -->

@php
    $doctorName = $doctor->display_name ?: 'Dr. '.$doctor->name;
    $money = fn ($amount) => '$'.number_format((float) $amount, 2);
@endphp

<div class="doctor-content">
<div class="container">
<div class="row">
<div class="col-lg-10 mx-auto">

    <div class="booking-wizard">
        <ul class="form-wizard-steps d-sm-flex align-items-center justify-content-center" id="progressbar2">
            @foreach (['Specialty', 'Appointment Type', 'Date & Time', 'Basic Information', 'Payment', 'Confirmation'] as $i => $label)
                <li @class(['progress-active' => $i + 1 === $step, 'progress-activated' => $i + 1 < $step])>
                    <div class="profile-step">
                        <span class="multi-steps">{{ $i + 1 }}</span>
                        <div class="step-section">
                            <h6>{{ $label }}</h6>
                        </div>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="booking-widget multistep-form mb-5">
        @if (session('error'))
            <div class="alert alert-warning">{{ session('error') }}</div>
        @endif
        @if (request()->query('upload') === 'too-large')
            <div class="alert alert-danger">The file you chose was too large. Please choose one up to 4 MB.</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @include('frontend.booking.step'.$step)
    </div>

    <div class="text-center">
        <p class="mb-0">Copyright © {{ date('Y') }}. All Rights Reserved, Doccure</p>
    </div>
</div>
</div>
</div>
</div>

		</div>
		<!-- /Main Wrapper -->

		<script src="{{ asset('backend/assets/js/jquery-3.7.1.min.js') }}"></script>
		<script src="{{ asset('backend/assets/js/bootstrap.bundle.min.js') }}"></script>
		@stack('scripts')
	</body>
</html>
