@php
    $bookable = $doctor->doctorSpecialities->filter(fn ($item) => $item->services->isNotEmpty());
    $selected = (int) old('speciality', $data[1]['speciality'] ?? $bookable->first()?->id);
    $chosen = array_map('intval', (array) old('services', $data[1]['services'] ?? []));
@endphp
<form method="POST" action="{{ route('doctor.booking.store', [$doctor->id, 1]) }}">
    @csrf
    <div class="card booking-card mb-0">
        <div class="card-header"><div class="booking-header pb-0">@include('frontend.booking.doctor')</div></div>
        <div class="card-body booking-body">
            <div class="card mb-0">
                <div class="card-body pb-1">
                    @if ($bookable->isEmpty())
                        <p>This doctor has not added any services yet, so booking is not possible.</p>
                    @else
                        <div class="mb-4 pb-4 border-bottom">
                            <label class="form-label" for="speciality">Select Speciality</label>
                            <select class="form-select" name="speciality" id="speciality">
                                @foreach ($bookable as $item)
                                    <option value="{{ $item->id }}" @selected($item->id === $selected)>{{ ucfirst($item->speciality->name) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <h6 class="mb-3">Services</h6>
                        @foreach ($bookable as $item)
                            <div class="row service-group" data-speciality="{{ $item->id }}" @style(['display: none' => $item->id !== $selected])>
                                @foreach ($item->services as $service)
                                    <div class="col-lg-4 col-md-6">
                                        <div class="service-item">
                                            <input class="form-check-input ms-0 mt-0" type="checkbox" name="services[]" value="{{ $service->id }}" id="service{{ $service->id }}"
                                                @checked(in_array($service->id, $chosen, true)) @disabled($item->id !== $selected)>
                                            <label class="form-check-label ms-2" for="service{{ $service->id }}">
                                                <span class="service-title d-block mb-1">{{ $service->name }}</span>
                                                <span class="fs-14 d-block">{{ $money($service->price) }}</span>
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>
        </div>
        @include('frontend.booking.footer', ['next' => 'Select Appointment Type', 'disabled' => $bookable->isEmpty()])
    </div>
</form>

@push('scripts')
<script>
    // Show (and send) only the services of the chosen speciality.
    $('#speciality').on('change', function () {
        var id = this.value;
        $('.service-group').each(function () {
            var show = String($(this).data('speciality')) === id;
            $(this).toggle(show).find('input').prop('disabled', !show);
        });
    });
</script>
@endpush
