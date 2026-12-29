<div class="card mb-0">
    <div class="card-body">
        <div class="d-flex align-items-center flex-wrap row-gap-2">
            <span class="avatar avatar-xxxl avatar-rounded me-2 flex-shrink-0"><img src="{{ $doctor->photoOrInitialsUrl() }}" alt="{{ $doctorName }}" style="object-fit: cover;"></span>
            <div>
                <h4 class="mb-1">{{ $doctorName }}</h4>
                <p class="text-indigo mb-2 fw-medium">{{ ucfirst($doctor->doctorSpecialities->first()?->speciality->name ?? $doctor->speciality?->name ?? 'General') }}</p>
                @if ($doctor->clinics->isNotEmpty())
                    <p class="mb-0"><i class="isax isax-location me-2"></i>{{ $doctor->clinics->first()->address }}</p>
                @endif
            </div>
        </div>
        @isset($summary)
            @if ($step > 1)
                <hr>
                <div class="row gx-2 gy-3">
                    <div class="col-lg-3 col-sm-6">
                        <h6 class="fs-14 fw-medium mb-1">Speciality</h6>
                        <p class="mb-0">{{ $summary['speciality'] }}</p>
                    </div>
                    <div class="col-lg-3 col-sm-6">
                        <h6 class="fs-14 fw-medium mb-1">Services</h6>
                        <p class="mb-0">{{ implode(', ', array_column($summary['services'], 'name')) }}</p>
                    </div>
                    @if ($step > 2 && $summary['type'])
                        <div class="col-lg-3 col-sm-6">
                            <h6 class="fs-14 fw-medium mb-1">Appointment type</h6>
                            <p class="mb-0">{{ $summary['type']->label() }}{{ $summary['clinic'] ? ' ('.$summary['clinic']->name.')' : '' }}</p>
                        </div>
                    @endif
                    @if ($step > 3 && $summary['date'])
                        <div class="col-lg-3 col-sm-6">
                            <h6 class="fs-14 fw-medium mb-1">Date & Time</h6>
                            <p class="mb-0">{{ \Carbon\Carbon::parse($summary['date'].' '.$summary['time'])->format('j M Y, h:i A') }}</p>
                        </div>
                    @endif
                </div>
            @endif
        @endisset
    </div>
</div>
