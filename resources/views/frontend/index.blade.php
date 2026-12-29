@extends('frontend.home_master')
@section('home')


			<!-- List -->
		@include('frontend.layout.list')	
			<!-- /List -->

			<!-- Doctor Section -->
		@include('frontend.layout.doctor')	
			<!-- /Doctor Section -->
  
			<!-- Services Section -->
		@include('frontend.layout.services')	
			<!-- /Services Section -->
			

		@include('frontend.layout.trusted')	


			<!-- App Section -->
		@include('frontend.layout.appsection')	
			<!-- /App Section -->

			<!-- Article Section -->
		@include('frontend.layout.article')	
			<!-- /Article Section -->

			<!-- Info Section -->
		@include('frontend.layout.info')	
			<!-- /Info Section -->

@endsection