@extends('frontend.home_master')
@section('home')

{{-- Placeholder patient dashboard: replace with the patient dashboard template. --}}
<div class="content">
	<div class="container">
		<div class="row justify-content-center">
			<div class="col-lg-8">
				<div class="card">
					<div class="card-body">
						@if (session('error'))
							<div class="alert alert-warning">{{ session('error') }}</div>
						@endif
						<h3 class="mb-2">Welcome, {{ auth()->user()->name }}</h3>
						<p class="mb-3">You are signed in as a patient ({{ auth()->user()->email }}).</p>
						<form method="POST" action="{{ route('logout') }}">
							@csrf
							<button type="submit" class="btn btn-primary-gradient">Logout</button>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

@endsection
