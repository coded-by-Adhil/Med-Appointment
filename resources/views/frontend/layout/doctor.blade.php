<section class="doctor-section">
<div class="container">
    <div class="section-header sec-header-one text-center aos" data-aos="fade-up">
        <span class="badge badge-primary">Featured Doctors</span>
        <h2>Our Highlighted Doctors</h2>
    </div>

    @if ($doctors->isEmpty())
        <div class="text-center py-5">
            <p>No doctors available at the moment.</p>
        </div>
    @else
    <div class="doctors-slider owl-carousel aos" data-aos="fade-up">

        @foreach ($doctors as $doctor)
        @php
            $doctorName = $doctor->display_name ?: 'Dr. '.$doctor->name;
            $speciality = $doctor->doctorSpecialities->first()?->speciality?->name ?? $doctor->speciality?->name;
            $clinic = $doctor->clinics->first();
            // Booking and details pages are not built yet; the links start working once these routes exist.
            $detailsUrl = Route::has('doctor.details') ? route('doctor.details', $doctor->id) : '#';
            $bookingUrl = Route::has('doctor.booking') ? route('doctor.booking', $doctor->id) : '#';
            // Without a photo, draw the initials inside the page (no extra download).
            $initials = e(mb_strtoupper(mb_substr($doctor->first_name, 0, 1).mb_substr((string) $doctor->last_name, 0, 1)));
            $photo = $doctor->profilePhotoUrl() ?? 'data:image/svg+xml,'.rawurlencode(
                '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#e0efff"/>'
                .'<text x="50" y="52" font-family="sans-serif" font-size="34" fill="#0E82FD" text-anchor="middle" dominant-baseline="middle">'.$initials.'</text></svg>'
            );
        @endphp
        <div class="card">
            <div class="card-img card-img-hover">
                <a href="{{ $detailsUrl }}">
                    <img src="{{ $photo }}" alt="{{ $doctorName }}" loading="lazy" decoding="async"
                        width="300" height="300" style="aspect-ratio: 1 / 1; object-fit: cover;">
                </a>
            </div>
            <div class="card-body p-0">
                <div class="d-flex active-bar align-items-center justify-content-between p-3">
                    <span class="text-indigo fw-medium fs-14 text-truncate me-2">{{ ucfirst($speciality ?? 'General') }}</span>
                    @if ($doctor->is_available)
                        <span class="badge bg-success-light d-inline-flex align-items-center">
                            <i class="fa-solid fa-circle fs-5 me-1"></i>
                            Available
                        </span>
                    @else
                        <span class="badge bg-danger-light d-inline-flex align-items-center">
                            <i class="fa-solid fa-circle fs-5 me-1"></i>
                            Unavailable
                        </span>
                    @endif
                </div>
                <div class="p-3 pt-0">
                    <div class="doctor-info-detail mb-3 pb-3">
                        <h3 class="mb-1 text-truncate">
                            <a href="{{ $detailsUrl }}">{{ $doctorName }}</a>
                        </h3>
                        <p class="d-flex align-items-center mb-0 fs-14">
                            <i class="isax isax-location me-2"></i>
                            <span class="text-truncate">{{ $clinic?->location ?? $doctor->designation ?? 'Location not added' }}</span>
                        </p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <p class="mb-1">Fees from</p>
                            <h3 class="text-orange">
                                {{ $doctor->services_min_price !== null ? '$'.number_format((float) $doctor->services_min_price) : 'N/A' }}
                            </h3>
                        </div>
                        <a href="{{ $bookingUrl }}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
                            <i class="isax isax-calendar-1 me-2"></i>
                            Book Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach

    </div>
    <div class="doctor-nav nav-bottom owl-nav"></div>
    @endif
</div>
</section>
