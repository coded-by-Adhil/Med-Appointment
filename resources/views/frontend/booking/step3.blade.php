<form method="POST" action="{{ route('doctor.booking.store', [$doctor->id, 3]) }}">
    @csrf
    <input type="hidden" name="date" value="{{ $date }}">
    <div class="card booking-card mb-0">
        <div class="card-header"><div class="booking-header pb-0">@include('frontend.booking.doctor')</div></div>
        <div class="card-body booking-body">
            <div class="card mb-0">
                <div class="card-body pb-1">
                    @if (! $slots)
                        <p>This doctor has no free times in the next {{ config('booking.days_ahead') }} days.</p>
                    @else
                        <h6 class="mb-3">Select Date</h6>
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            @foreach (array_keys($slots) as $day)
                                <a href="{{ route('doctor.booking', [$doctor->id, 3, 'date' => $day]) }}" @class(['btn btn-sm', 'btn-primary' => $day === $date, 'btn-light border' => $day !== $date])>
                                    {{ \Carbon\Carbon::parse($day)->format('D, j M') }}
                                </a>
                            @endforeach
                        </div>
                        <div class="booking-wizard-slots">
                            @php
                                $groups = collect($slots[$date])->groupBy(fn ($time) => $time < '12:00' ? 'Morning' : ($time < '17:00' ? 'Afternoon' : 'Evening'));
                                $picked = old('time', ($data[3]['date'] ?? null) === $date ? $data[3]['time'] : null);
                            @endphp
                            @foreach ($groups as $label => $times)
                                <div class="book-title"><h6 class="fs-14 mb-2">{{ $label }}</h6></div>
                                <div class="token-slot mt-2 mb-3">
                                    @foreach ($times as $time)
                                        <div class="form-check-inline visits me-0">
                                            <label class="visit-btns">
                                                <input type="radio" class="form-check-input" name="time" value="{{ $time }}" @checked($picked === $time)>
                                                <span class="visit-rsn">{{ \Carbon\Carbon::parse($time)->format('h:i A') }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @include('frontend.booking.footer', ['next' => 'Add Basic Information', 'disabled' => ! $slots])
    </div>
</form>
