<div class="card booking-card">
    <div class="card-header">
        <h5 class="d-flex align-items-center mb-0"><i class="isax isax-tick-circle5 text-success me-2"></i>Booking Received</h5>
    </div>
    <div class="card-body booking-body">
        <p>Your payment was successful and your appointment with <span class="text-dark">{{ $doctorName }}</span> is
            <b>{{ strtolower($booking->status->label()) }}</b>. The doctor will confirm it, and you can follow the status on your dashboard.</p>
        @include('booking.details')
        <div class="d-flex flex-wrap gap-2 mt-3">
            <a href="{{ route('patient.bookings.show', $booking) }}" class="btn btn-md btn-primary-gradient rounded-pill">View Invoice</a>
            <a href="{{ route('patient.bookings') }}" class="btn btn-md btn-dark rounded-pill">My Appointments</a>
        </div>
    </div>
</div>
