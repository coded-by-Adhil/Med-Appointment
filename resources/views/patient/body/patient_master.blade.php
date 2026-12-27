<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1.0">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		<title>Patient Dashboard | Doccure</title>
		
		<!-- Favicon -->
		<link rel="shortcut icon" href="{{ asset('backend/assets/img/favicon.png') }}" type="image/x-icon">

		<!-- Apple Touch Icon -->
		<link rel="apple-touch-icon" sizes="180x180" href="{{ asset('backend/assets/img/apple-touch-icon.png') }}">

		<!-- Theme Settings Js -->
		<script src="{{ asset('backend/assets/js/theme-script.js') }}"></script>
		
		<!-- Bootstrap CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap.min.css') }}">
		
		<!-- Fontawesome CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/fontawesome/css/fontawesome.min.css') }}">
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/fontawesome/css/all.min.css') }}">

		<!-- Iconsax CSS-->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/iconsax.css') }}">

		<!-- Feathericon CSS -->
    	<link rel="stylesheet" href="{{ asset('backend/assets/css/feather.css') }}">

		<!-- Owl carousel CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/owl.carousel.min.css') }}">

		<!-- select CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/select2/css/select2.min.css') }}">

		<!-- Datepicker CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/bootstrap-datetimepicker.min.css') }}">

		<!-- Apex Css -->
		<link rel="stylesheet" href="{{ asset('backend/assets/plugins/apex/apexcharts.css') }}">
		
		<!-- Main CSS -->
		<link rel="stylesheet" href="{{ asset('backend/assets/css/custom.css') }}">
	
	</head>
	<body>

		<!-- Main Wrapper -->
		<div class="main-wrapper">

			<!-- Header + Breadcrumb -->
			@include('patient.body.header')

			<!-- Page Content -->
			<div class="content">
				<div class="container">

					<div class="row">
						<div class="col-lg-4 col-xl-3 theiaStickySidebar">

							<!-- Profile Sidebar -->
							@include('patient.body.sidebar')

						</div>

						<div class="col-lg-8 col-xl-9">
							@if (session('error'))
								<div class="alert alert-warning">{{ session('error') }}</div>
							@endif

							@if (request()->query('upload') === 'too-large')
								{{-- Set by bootstrap/app.php when a form's files were larger than the server accepts. --}}
								<div class="alert alert-danger">The file you chose was too large (limit {{ ini_get('post_max_size') }}), so nothing was saved.</div>
							@endif

							@yield('patient')
						</div>
					</div>

				</div>
			</div>
			<!-- /Page Content -->

			<!-- Footer Section -->
			@include('patient.body.footer')

		</div>
		<!-- /Main Wrapper -->

		@yield('modals')

		<!-- jQuery -->
		<script src="{{ asset('backend/assets/js/jquery-3.7.1.min.js') }}"></script>
		
		<!-- Bootstrap Core JS -->
		<script src="{{ asset('backend/assets/js/bootstrap.bundle.min.js') }}"></script>
		
		<!-- Sticky Sidebar JS -->
        <script src="{{ asset('backend/assets/plugins/theia-sticky-sidebar/ResizeSensor.js') }}"></script>
        <script>
			// theia-sticky-sidebar.js is not in the theme files; this stand-in stops script.js from failing on its first call.
			if (!$.fn.theiaStickySidebar) { $.fn.theiaStickySidebar = function () { return this; }; }
		</script>

		<!-- select JS -->
		<script src="{{ asset('backend/assets/plugins/select2/js/select2.min.js') }}"></script>

		<!-- Owl Carousel JS -->
		<script src="{{ asset('backend/assets/js/owl.carousel.min.js') }}"></script>

		<!-- Apexchart JS -->
		<script src="{{ asset('backend/assets/plugins/apex/apexcharts.min.js') }}"></script>
		<script src="{{ asset('backend/assets/plugins/apex/chart-data.js') }}"></script>

		<!-- Datepicker JS -->
		<script src="{{ asset('backend/assets/js/moment.min.js') }}"></script>
		<script src="{{ asset('backend/assets/js/bootstrap-datetimepicker.min.js') }}"></script>

		<!-- Circle Progress JS -->
		<script src="{{ asset('backend/assets/js/circle-progress.min.js') }}"></script>
		
		<!-- Custom JS -->
		<script src="{{ asset('backend/assets/js/script.js') }}"></script>

		@stack('scripts')
		
	</body>
</html>
