@extends('patient.body.patient_master')
@section('patient')
    <div class="dashboard-header">
        <h3>My Appointments</h3>
    </div>
    <div class="card">
        <div class="card-body">
            @include('patient.dashboard.bookings.table')
        </div>
    </div>
    {{ $bookings->links('pagination::bootstrap-5') }}
@endsection
