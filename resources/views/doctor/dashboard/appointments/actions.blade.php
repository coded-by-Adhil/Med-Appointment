<div class="d-flex flex-wrap gap-1">
    @foreach ($booking->status->next() as $next)
        @continue($next === \App\Enums\BookingStatus::Completed && ! $booking->hasStarted())
        <form method="POST" action="{{ route('doctor.appointments.update', $booking) }}"
            @if ($next === \App\Enums\BookingStatus::Cancelled) onsubmit="return confirm('Cancel this appointment? The payment will be marked as refunded.')" @endif>
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="{{ $next->value }}">
            <button type="submit" @class(['btn btn-sm', 'btn-danger' => $next === \App\Enums\BookingStatus::Cancelled, 'btn-success' => $next !== \App\Enums\BookingStatus::Cancelled])>
                {{ match ($next) { \App\Enums\BookingStatus::Confirmed => 'Confirm', \App\Enums\BookingStatus::Completed => 'Complete', default => 'Cancel' } }}
            </button>
        </form>
    @endforeach
</div>
