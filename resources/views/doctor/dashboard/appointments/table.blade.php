<div class="table-responsive">
    <table class="table table-hover table-center mb-0">
        <thead>
            <tr><th>Patient</th><th>Date & Time</th><th>Type</th><th>Amount</th><th>Status</th><th>Action</th></tr>
        </thead>
        <tbody>
            @forelse ($bookings as $booking)
                <tr>
                    <td>
                        <a href="{{ route('doctor.appointments.show', $booking) }}">{{ $booking->patientName() }}</a>
                        <br><small>{{ $booking->number }}</small>
                    </td>
                    <td>{{ $booking->whenLabel() }}</td>
                    <td>{{ $booking->appointment_type->label() }}</td>
                    <td>${{ number_format((float) $booking->total_amount, 2) }}<br><small>{{ $booking->payment?->statusLabel() }}</small></td>
                    <td><span class="badge {{ $booking->status->badge() }}">{{ $booking->status->label() }}</span></td>
                    <td>@include('doctor.dashboard.appointments.actions')</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">No appointments.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
