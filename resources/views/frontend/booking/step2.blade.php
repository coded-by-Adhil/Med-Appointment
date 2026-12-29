@php
    $types = collect(\App\Enums\AppointmentType::cases())
        ->reject(fn ($type) => $type === \App\Enums\AppointmentType::Clinic && $doctor->clinics->isEmpty());
    $type = (int) old('appointment_type', $data[2]['appointment_type'] ?? $types->first()->value);
    $clinicId = (int) old('clinic_id', $data[2]['clinic_id'] ?? ($doctor->clinics->count() === 1 ? $doctor->clinics->first()->id : 0));
@endphp
<form method="POST" action="{{ route('doctor.booking.store', [$doctor->id, 2]) }}">
    @csrf
    <div class="card booking-card mb-0">
        <div class="card-header"><div class="booking-header pb-0">@include('frontend.booking.doctor')</div></div>
        <div class="card-body booking-body">
            <div class="card mb-0">
                <div class="card-body pb-1">
                    <h6 class="mb-3">Select Appointment Type</h6>
                    <div class="row">
                        @foreach ($types as $option)
                            <div class="col-md-4 col-sm-4">
                                <div class="radio-select text-center">
                                    <input class="form-check-input ms-0 mt-0" type="radio" name="appointment_type" value="{{ $option->value }}" id="type{{ $option->value }}" @checked($type === $option->value)>
                                    <label class="form-check-label" for="type{{ $option->value }}">
                                        <i class="isax {{ $option->icon() }}"></i>
                                        <span class="service-title d-block">{{ $option->label() }}</span>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($doctor->clinics->isNotEmpty())
                        <div class="clinics-path" id="clinics" @style(['display: none' => $type !== 1])>
                            <h6 class="mb-3">Select Clinic</h6>
                            @foreach ($doctor->clinics as $clinic)
                                <div class="service-item">
                                    <input class="form-check-input ms-0 mt-0" type="radio" name="clinic_id" value="{{ $clinic->id }}" id="clinic{{ $clinic->id }}" @checked($clinicId === $clinic->id)>
                                    <label class="form-check-label ms-2" for="clinic{{ $clinic->id }}">
                                        <span class="service-title d-block mb-1">{{ $clinic->name }}</span>
                                        <span class="fs-14">{{ $clinic->address }}, {{ $clinic->location }}</span>
                                    </label>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
        @include('frontend.booking.footer', ['next' => 'Select Date & Time'])
    </div>
</form>

@push('scripts')
<script>
    $('input[name="appointment_type"]').on('change', function () {
        $('#clinics').toggle(this.value === '1');
    });
</script>
@endpush
