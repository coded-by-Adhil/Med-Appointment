@extends('doctor.body.docotor_master')
@section('doctor')
    <div class="dashboard-header">
        <h3>Appointment {{ $booking->number }}</h3>
        <a href="{{ route('doctor.appointments') }}" class="btn btn-light border rounded-pill">Back</a>
    </div>
    @include('doctor.dashboard.appointments.flash')
    <div class="card">
        <div class="card-body">
            @include('booking.details')
            <hr>
            <h6 class="mb-3">Patient</h6>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="form-label">Name</label><div class="form-plain-text">{{ $booking->patientName() }}</div></div>
                <div class="col-md-6 mb-3"><label class="form-label">Phone</label><div class="form-plain-text">{{ $booking->phone }}</div></div>
                <div class="col-md-6 mb-3"><label class="form-label">Email</label><div class="form-plain-text">{{ $booking->email }}</div></div>
                <div class="col-md-6 mb-3"><label class="form-label">Symptoms</label><div class="form-plain-text">{{ $booking->symptoms ?: '-' }}</div></div>
                <div class="col-md-12 mb-3"><label class="form-label">Reason for Visit</label><div class="form-plain-text" style="white-space: pre-line;">{{ $booking->reason }}</div></div>
                @if ($booking->attachment)
                    <div class="col-md-12 mb-3"><a href="{{ route('bookings.attachment', $booking) }}">Download attachment</a></div>
                @endif
                <div class="col-md-12 mb-3">
                    <label class="form-label">Payment</label>
                    <div class="form-plain-text">${{ number_format((float) $booking->total_amount, 2) }} - {{ $booking->payment?->statusLabel() }}</div>
                </div>
            </div>
            @include('doctor.dashboard.appointments.actions')
        </div>
    </div>
@endsection
