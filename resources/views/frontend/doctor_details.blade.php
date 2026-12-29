@extends('frontend.home_master')
@section('home')

@php
    $doctorName = $doctor->display_name ?: 'Dr. '.$doctor->name;

    $specialityNames = $doctor->doctorSpecialities->pluck('speciality.name')->filter();
    if ($specialityNames->isEmpty() && $doctor->speciality) {
        $specialityNames = collect([$doctor->speciality->name]);
    }
    $specialityNames = $specialityNames->map(fn ($name) => ucfirst($name));

    $services = $doctor->doctorSpecialities->flatMap->services;
    $minPrice = $services->min('price');
    $maxPrice = $services->max('price');
    $money = fn ($amount) => '$'.number_format((float) $amount, fmod((float) $amount, 1) ? 2 : 0);

    $clinic = $doctor->clinics->first();
    $currentJob = $doctor->experiences->firstWhere('is_current', true);
    $firstStart = $doctor->experiences->min('start_date');
    $yearsInPractice = $firstStart ? (int) $firstStart->diffInYears(today()) : 0;

    $today = today(config('booking.timezone'));

    // Weekly hours, and the coming open days within the next two weeks.
    $hours = $doctor->businessHours->keyBy(fn ($hour) => $hour->day_of_week->value);
    $todayHours = $hours->get($today->dayOfWeekIso);
    $openDates = collect(range(0, 13))
        ->map(fn ($offset) => $today->addDays($offset))
        ->filter(fn ($date) => $hours->get($date->dayOfWeekIso)?->is_open);

    $bookingUrl = route('doctor.booking', $doctor->id);
    $placeholderLogo = asset('backend/assets/img/icons/building-icon.svg');

    // Only sections with something to show get a tab.
    $tabs = array_filter([
        'doc_bio' => $isDemo ? 'Doctor Bio' : null,
        'experience' => $doctor->experiences->isNotEmpty() ? 'Experience' : null,
        'education' => $doctor->educations->isNotEmpty() ? 'Education' : null,
        'speciality' => $specialityNames->isNotEmpty() ? 'Speciality' : null,
        'services' => $services->isNotEmpty() ? 'Treatments' : null,
        'availability' => $openDates->isNotEmpty() ? 'Availability' : null,
        'clinic' => $doctor->clinics->isNotEmpty() ? 'Clinics' : null,
        'membership' => $doctor->memberships->isNotEmpty() ? 'Memberships' : null,
        'bussiness_hour' => $hours->isNotEmpty() ? 'Business Hours' : null,
        'review' => $isDemo ? 'Review' : null,
    ]);
@endphp

<!-- Breadcrumb -->
<div class="breadcrumb-bar">
    <div class="container">
        <div class="row align-items-center inner-banner">
            <div class="col-md-12 col-12 text-center">
                <nav aria-label="breadcrumb" class="page-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}"><i class="isax isax-home-15"></i></a></li>
                        <li class="breadcrumb-item" aria-current="page">Doctors</li>
                        <li class="breadcrumb-item active">{{ $doctorName }}</li>
                    </ol>
                    <h2 class="breadcrumb-title">Doctor Profile</h2>
                </nav>
            </div>
        </div>
    </div>
    <div class="breadcrumb-bg">
        <img src="{{ asset('backend/assets/img/bg/breadcrumb-bg-01.png') }}" alt="img" class="breadcrumb-bg-01">
        <img src="{{ asset('backend/assets/img/bg/breadcrumb-bg-02.png') }}" alt="img" class="breadcrumb-bg-02">
        <img src="{{ asset('backend/assets/img/bg/breadcrumb-icon.png') }}" alt="img" class="breadcrumb-bg-03">
        <img src="{{ asset('backend/assets/img/bg/breadcrumb-icon.png') }}" alt="img" class="breadcrumb-bg-04">
    </div>
</div>
<!-- /Breadcrumb -->

<!-- Page Content -->
<div class="content">
    <div class="container">

        @if (session('error'))
            <div class="alert alert-warning">{{ session('error') }}</div>
        @endif

        <!-- Doctor Widget -->
        <div class="card doc-profile-card">
            <div class="card-body">
                <div class="doctor-widget doctor-profile-two">
                    <div class="doc-info-left">
                        <div class="doctor-img">
                            <img src="{{ $doctor->photoOrInitialsUrl() }}" class="img-fluid" alt="{{ $doctorName }}"
                                width="180" height="180" style="aspect-ratio: 1 / 1; object-fit: cover;">
                        </div>
                        <div class="doc-info-cont">
                            @if ($doctor->is_available)
                                <span class="badge doc-avail-badge"><i class="fa-solid fa-circle"></i>Available </span>
                            @else
                                <span class="badge bg-danger-light mb-3"><i class="fa-solid fa-circle fs-5 me-1"></i>Unavailable</span>
                            @endif
                            <h4 class="doc-name">{{ $doctorName }} <img src="{{ asset('backend/assets/img/icons/badge-check.svg') }}" alt="Verified">
                                @if ($specialityNames->isNotEmpty())
                                    <span class="badge doctor-role-badge"><i class="fa-solid fa-circle"></i>{{ $specialityNames->first() }}</span>
                                @endif
                            </h4>
                            @if ($doctor->designation)
                                <p>{{ $doctor->designation }}</p>
                            @endif
                            @if ($doctor->languages->isNotEmpty())
                                <p>Speaks : {{ $doctor->languages->pluck('language')->implode(', ') }}</p>
                            @endif
                            @if ($clinic)
                                <p class="address-detail"><span class="loc-icon"><i class="feather-map-pin"></i></span>{{ $clinic->address }} <a href="#clinic" class="view-text">( View Location )</a></p>
                            @endif
                        </div>
                    </div>
                    <div class="doc-info-right">
                        <ul class="doctors-activities">
                            @if ($currentJob)
                                <li>
                                    <div class="hospital-info">
                                        <span class="list-icon"><img src="{{ asset('backend/assets/img/icons/watch-icon.svg') }}" alt="Img"></span>
                                        <p>{{ $currentJob->employment_type->label() }}{{ $isDemo ? ', Online Therapy Available' : '' }}</p>
                                    </div>
                                </li>
                            @endif
                            @if ($isDemo)
                                <li>
                                    <div class="hospital-info">
                                        <span class="list-icon"><img src="{{ asset('backend/assets/img/icons/thumb-icon.svg') }}" alt="Img"></span>
                                        <p><b>94% </b> Recommended</p>
                                    </div>
                                </li>
                            @endif
                            <li>
                                @if ($currentJob || $clinic)
                                    <div class="hospital-info">
                                        <span class="list-icon"><img src="{{ $placeholderLogo }}" alt="Img"></span>
                                        <p>{{ $currentJob?->hospital ?? $clinic->name }}</p>
                                    </div>
                                @endif
                                @if ($doctor->is_available)
                                    <h5 class="accept-text"><span><i class="feather-check"></i></span>Accepting New Patients</h5>
                                @endif
                            </li>
                            @if ($isDemo)
                                <li>
                                    <div class="rating">
                                        @for ($i = 0; $i < 5; $i++)
                                            <i class="fas fa-star filled"></i>
                                        @endfor
                                        <span>5.0</span>
                                        <a href="#review" class="d-inline-block average-rating">150 Reviews</a>
                                    </div>
                                    <ul class="contact-doctors">
                                        <li><a href="#"><span><img src="{{ asset('backend/assets/img/icons/device-message2.svg') }}" alt="Img"></span>Chat</a></li>
                                        <li><a href="#"><span class="bg-violet"><i class="feather-phone-forwarded"></i></span>Audio Call</a></li>
                                        <li><a href="#"><span class="bg-indigo" style="background: transparent !important;"><i class="fa-solid fa-video"></i></span>Video Call</a></li>
                                    </ul>
                                </li>
                            @endif
                        </ul>
                    </div>
                </div>
                <div class="doc-profile-card-bottom">
                    <ul>
                        @if ($isDemo)
                            <li>
                                <span class="bg-blue"><img src="{{ asset('backend/assets/img/icons/calendar3.svg') }}" alt="Img"></span>
                                Nearly 200+ Appointment Booked
                            </li>
                        @endif
                        @if ($yearsInPractice > 0)
                            <li>
                                <span class="bg-dark-blue"><img src="{{ asset('backend/assets/img/icons/bullseye.svg') }}" alt="Img"></span>
                                In Practice for {{ $yearsInPractice }} {{ Str::plural('Year', $yearsInPractice) }}
                            </li>
                        @endif
                    </ul>
                    <div class="bottom-book-btn">
                        @if ($minPrice !== null)
                            <p><span>Price : {{ $money($minPrice) }}{{ $maxPrice > $minPrice ? ' - '.$money($maxPrice) : '' }} </span> for a Session</p>
                        @endif
                        <div class="clinic-booking">
                            <a class="apt-btn" href="{{ $bookingUrl }}">Book Appointment</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /Doctor Widget -->

        <div class="doctors-detailed-info">
            @if ($tabs)
                <ul class="information-title-list">
                    @foreach ($tabs as $anchor => $label)
                        <li @class(['active' => $loop->first])><a href="#{{ $anchor }}">{{ $label }}</a></li>
                    @endforeach
                </ul>
            @endif
            <div class="doc-information-main">
                @if (! $tabs)
                    <p>This doctor has not added more details yet.</p>
                @endif

                @if ($isDemo)
                    <div class="doc-information-details bio-detail" id="doc_bio">
                        <div class="detail-title">
                            <h4>Doctor Bio</h4>
                        </div>
                        <p>“Highly motivated and experienced doctor with a passion for providing excellent care to patients.
                            Experienced in a wide variety of medical settings, with particular expertise in diagnostics,
                            primary care and emergency medicine. Committed to delivering compassionate, personalized care
                            to each and every patient.”</p>
                    </div>
                @endif

                @if ($doctor->experiences->isNotEmpty())
                    <div class="doc-information-details" id="experience">
                        <div class="detail-title">
                            <h4>Practice Experience</h4>
                        </div>
                        @foreach ($doctor->experiences as $experience)
                            <div class="experience-info">
                                <div class="experience-logo">
                                    <span><img src="{{ $experience->logoUrl() ?? $placeholderLogo }}" alt="{{ $experience->hospital }}" width="60" height="60" style="width: 60px; height: 60px; object-fit: contain;" loading="lazy"></span>
                                </div>
                                <div @class(['experience-content', 'mb-0' => $loop->last])>
                                    <h5>{{ $experience->hospital }}</h5>
                                    <ul class="ent-list">
                                        @if ($experience->title)
                                            <li>{{ $experience->title }}</li>
                                        @endif
                                        <li>{{ $experience->location }}</li>
                                    </ul>
                                    <ul class="date-list">
                                        <li>{{ $experience->start_date->format('M Y') }} - {{ $experience->is_current ? 'Present' : $experience->end_date?->format('M Y') }}</li>
                                        <li>{{ $experience->durationLabel() }}</li>
                                    </ul>
                                    <p>{{ $experience->job_description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($doctor->educations->isNotEmpty())
                    <div class="doc-information-details" id="education">
                        <div class="detail-title">
                            <h4>Education</h4>
                        </div>
                        @foreach ($doctor->educations as $education)
                            <div class="experience-info">
                                <div class="experience-logo">
                                    <span><img src="{{ $education->logoUrl() ?? $placeholderLogo }}" alt="{{ $education->institution }}" width="60" height="60" style="width: 60px; height: 60px; object-fit: contain;" loading="lazy"></span>
                                </div>
                                <div class="experience-content">
                                    <h5>{{ $education->institution }}</h5>
                                    <ul class="ent-list">
                                        <li>{{ $education->course }}</li>
                                    </ul>
                                    <ul class="date-list">
                                        <li>{{ $education->start_date->format('M Y') }} - {{ $education->end_date->format('M Y') }}</li>
                                        <li>{{ $education->durationLabel() }}</li>
                                    </ul>
                                    <p>{{ $education->description }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($specialityNames->isNotEmpty())
                    <div class="doc-information-details" id="speciality">
                        <div class="detail-title">
                            <h4>Speciality</h4>
                        </div>
                        <ul class="special-links">
                            @foreach ($specialityNames as $specialityName)
                                <li><a href="javascript:void(0);">{{ $specialityName }}</a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($services->isNotEmpty())
                    <div class="doc-information-details" id="services">
                        <div class="detail-title">
                            <h4>Services & Pricing</h4>
                        </div>
                        <ul class="special-links">
                            @foreach ($services as $service)
                                <li><a href="javascript:void(0);">{{ $service->name }} <span>{{ $money($service->price) }}</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($openDates->isNotEmpty())
                    <div class="doc-information-details" id="availability">
                        <div class="detail-title slider-nav d-flex justify-content-between align-items-center">
                            <h4>Availability</h4>
                            <div class="nav nav-container slide-2"></div>
                        </div>
                        <div class="availability-slots-slider owl-carousel">
                            @foreach ($openDates as $date)
                                <div class="availability-date">
                                    <div class="book-date">
                                        <h6>{{ $date->format('D, j M') }}</h6>
                                        <span>{{ $hours->get($date->dayOfWeekIso)->hoursLabel() }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($doctor->clinics->isNotEmpty())
                    <div class="doc-information-details" id="clinic">
                        <div class="detail-title">
                            <h4>Clinics & Locations</h4>
                        </div>
                        @foreach ($doctor->clinics as $doctorClinic)
                            <div @class(['clinic-loc', 'mb-0' => $loop->last])>
                                <div class="row align-items-center">
                                    <div class="col-lg-7">
                                        <div class="clinic-info">
                                            <div class="clinic-img"><img src="{{ $doctorClinic->logoUrl() ?? $placeholderLogo }}" alt="{{ $doctorClinic->name }}" width="80" height="80" style="width: 80px; height: 80px; object-fit: contain;" loading="lazy"></div>
                                            <div class="detail-clinic">
                                                <h5>{{ $doctorClinic->name }}</h5>
                                                @if ($minPrice !== null)
                                                    <span>From {{ $money($minPrice) }} / Appointment</span>
                                                @endif
                                                <p>{{ $doctorClinic->address }}</p>
                                            </div>
                                        </div>
                                        @if ($doctorClinic->images->isNotEmpty())
                                            <div class="d-flex flex-wrap gap-2">
                                                @foreach ($doctorClinic->images as $image)
                                                    <a href="{{ $image->url() }}" target="_blank" rel="noopener">
                                                        <img src="{{ $image->url() }}" alt="{{ $doctorClinic->name }} photo" class="rounded" width="70" height="70" style="width: 70px; height: 70px; object-fit: cover;" loading="lazy">
                                                    </a>
                                                @endforeach
                                            </div>
                                        @endif
                                    </div>
                                    <div class="col-lg-5">
                                        <div class="contact-map d-flex">
                                            <iframe src="https://www.google.com/maps?q={{ urlencode($doctorClinic->address.', '.$doctorClinic->location) }}&output=embed"
                                                title="Map of {{ $doctorClinic->name }}" class="w-100" allowfullscreen loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($doctor->memberships->isNotEmpty())
                    <div class="doc-information-details" id="membership">
                        <div class="detail-title">
                            <h4>Membership</h4>
                        </div>
                        @foreach ($doctor->memberships as $membership)
                            <div @class(['member-ship-info', 'mb-0' => $loop->last])>
                                <span class="mem-check"><i class="fa-solid fa-check"></i></span>
                                <p><b>{{ $membership->title }}</b>@if ($membership->about) - {{ $membership->about }}@endif</p>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if ($hours->isNotEmpty())
                    <div class="doc-information-details" id="bussiness_hour">
                        <div class="detail-title">
                            <h4>Business Hours</h4>
                        </div>
                        <div class="hours-business">
                            <ul>
                                <li>
                                    <div class="today-hours">
                                        <h6>Today</h6>
                                        <span>{{ $today->format('j M Y') }}</span>
                                    </div>
                                    <div class="availed">
                                        @if ($todayHours?->is_open)
                                            <span class="badge doc-avail-badge"><i class="fa-solid fa-circle"></i>Open </span>
                                        @endif
                                        <p>{{ $todayHours?->hoursLabel() ?? 'Closed' }}</p>
                                    </div>
                                </li>
                                @foreach (\App\Enums\WeekDay::cases() as $day)
                                    <li>
                                        <h6>{{ $day->label() }}</h6>
                                        <p>{{ $hours->get($day->value)?->hoursLabel() ?? 'Closed' }}</p>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @if ($isDemo)
                    <div class="doc-information-details" id="review">
                        <div class="detail-title">
                            <h4>Reviews (Demo)</h4>
                        </div>
                        <div class="doc-review-card">
                            <div class="user-info-review">
                                <div class="reviewer-img">
                                    <span class="avatar-img"><img src="{{ asset('backend/assets/img/clients/client-13.jpg') }}" alt="Img" loading="lazy"></span>
                                    <div class="review-star">
                                        <a href="javascript:void(0);">Demo Patient</a>
                                        <div class="rating">
                                            @for ($i = 0; $i < 5; $i++)
                                                <i class="fas fa-star filled"></i>
                                            @endfor
                                            <span>5.0 | 2 days ago</span>
                                        </div>
                                    </div>
                                </div>
                                <span class="thumb-icon"><i class="fa-regular fa-thumbs-up"></i>Yes,Recommend for Appointment</span>
                            </div>
                            <p>The doctor listened carefully, explained everything clearly and did not rush the visit.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    </div>
</div>
<!-- /Page Content -->

@endsection
