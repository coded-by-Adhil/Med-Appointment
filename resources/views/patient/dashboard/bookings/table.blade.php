<div class="table-responsive">
    <table class="table table-hover table-center mb-0">
        <thead>
            <tr><th>Booking</th><th>Doctor</th><th>Date & Time</th><th>Type</th><th>Amount</th><th>Status</th><th></th></tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td><a href="{{ route('patient.bookings.show', $booking) }}">{{ $booking->number }}</a></td>
                    <td><a href="{{ route('doctor.details', $booking->doctor_id) }}">{{ $booking->doctor->display_name ?: 'Dr. '.$booking->doctor->name }}</a></td>
                    <td>{{ $booking->whenLabel() }}</td>
                    <td>{{ $booking->appointment_type->label() }}</td>
                    <td>${{ number_format((float) $booking->total_amount, 2) }}<br><small>{{ $booking->payment?->statusLabel() }}</small></td>
                    <td><span class="badge {{ $booking->status->badge() }}">{{ $booking->status->label() }}</span></td>
                    <td><a href="{{ route('patient.bookings.show', $booking) }}" class="btn btn-sm btn-light">Invoice</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">No appointments yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
