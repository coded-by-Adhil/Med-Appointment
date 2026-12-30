@extends('patient.body.patient_master')
@section('patient')

<div class="dashboard-header">
    <h3>Appointments</h3>
    <ul class="header-list-btns">
        <li>
            <form method="GET" action="{{ route('patient.bookings') }}" class="input-block dash-search-input">
                <input type="hidden" name="tab" value="{{ $tab }}">
                <input type="text" class="form-control" name="search" value="{{ $search }}" maxlength="50" placeholder="Search">
                <span class="search-icon"><i class="isax isax-search-normal"></i></span>
            </form>
        </li>
        <li>
            <div class="view-icons">
                <a href="{{ route('patient.bookings') }}" class="active"><i class="isax isax-grid-7"></i></a>
            </div>
        </li>
        <li>
            <div class="view-icons">
                <a href="#"><i class="fa-solid fa-th"></i></a>
            </div>
        </li>
    </ul>
</div>
<div class="appointment-tab-head">
    <div class="appointment-tabs">
        <ul class="nav nav-pills inner-tab " id="pills-tab" role="tablist">
            @foreach (['upcoming' => ['upcoming', 'Upcoming'], 'cancelled' => ['cancel', 'Cancelled'], 'completed' => ['complete', 'Completed']] as $name => [$id, $label])
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $tab === $name ? 'active' : '' }}" id="pills-{{ $id }}-tab" data-bs-toggle="pill" data-bs-target="#pills-{{ $id }}" type="button" role="tab" aria-controls="pills-{{ $id }}" aria-selected="{{ $tab === $name ? 'true' : 'false' }}">{{ $label }}<span>{{ $tabs[$name]->total() }}</span></button>
                </li>
            @endforeach
        </ul>
    </div>

</div>

<div class="tab-content appointment-tab-content">
    @foreach (['upcoming' => 'upcoming', 'cancelled' => 'cancel', 'completed' => 'complete'] as $name => $id)
        <div class="tab-pane fade {{ $tab === $name ? 'show active' : '' }}" id="pills-{{ $id }}" role="tabpanel" aria-labelledby="pills-{{ $id }}-tab">
            @forelse ($tabs[$name] as $booking)
                @php($doctorName = $booking->doctor->display_name ?: 'Dr. '.$booking->doctor->name)
                <!-- Appointment List -->
                <div class="appointment-wrap">
                    <ul>
                        <li>
                            <div class="patinet-information">
                                <a href="{{ route('patient.bookings.show', $booking) }}">
                                    <img src="{{ $booking->doctor->photoOrInitialsUrl() }}" alt="{{ $doctorName }}">
                                </a>
                                <div class="patient-info">
                                    <p>#{{ $booking->number }}</p>
                                    <h6><a href="{{ route('patient.bookings.show', $booking) }}">{{ $doctorName }}</a></h6>
                                </div>
                            </div>
                        </li>
                        <li class="appointment-info">
                            <p><i class="isax isax-clock5"></i>{{ $booking->appointment_date->format('j M Y') }} {{ \App\Models\DoctorBusinessHour::displayTime($booking->start_time) }}</p>
                            <ul class="d-flex apponitment-types">
                                <li>{{ ucfirst($booking->speciality_name ?: 'General Visit') }}</li>
                                <li>{{ $booking->appointment_type->label() }}</li>
                            </ul>
                        </li>
                        <li class="mail-info-patient">
                            <ul>
                                <li><i class="isax isax-sms5"></i>{{ $booking->doctor->email }}</li>
                                @if ($booking->doctor->phone)
                                    <li><i class="isax isax-call5"></i>{{ $booking->doctor->phone }}</li>
                                @endif
                            </ul>
                        </li>
                        @if ($name !== 'cancelled')
                            <li class="appointment-action">
                                <ul>
                                    <li>
                                        <a href="{{ route('patient.bookings.show', $booking) }}"><i class="isax isax-eye4"></i></a>
                                    </li>
                                    <li>
                                        <a href="#"><i class="isax isax-messages-25"></i></a>
                                    </li>
                                    @if ($name === 'upcoming')
                                        <li>
                                            <a href="#"><i class="isax isax-close-circle5"></i></a>
                                        </li>
                                    @endif
                                </ul>
                            </li>
                        @endif
                        @if ($name === 'cancelled')
                            <li class="appointment-detail-btn">
                                <a href="{{ route('doctor.booking', $booking->doctor_id) }}" class="btn btn-md btn-primary-gradient"><i class="isax isax-calendar-tick5 me-1"></i>Reschedule</a>
                            </li>
                        @elseif ($booking->status === \App\Enums\BookingStatus::Confirmed)
                            <li class="appointment-detail-btn">
                                <a href="#" class="btn btn-md btn-primary-gradient"><i class="isax isax-calendar-tick5 me-1"></i>Attend</a>
                            </li>
                        @endif
                    </ul>
                </div>
                <!-- /Appointment List -->
            @empty
                <p class="text-center">No appointments found.</p>
            @endforelse

            @if ($tabs[$name]->hasPages())
                <!-- Pagination -->
                <div class="pagination dashboard-pagination">
                    <ul>
                        @foreach ($tabs[$name]->onEachSide(1)->linkCollection() as $link)
                            <li>
                                <a href="{{ $link['url'] ?? '#' }}" class="page-link {{ $loop->first ? 'prev' : '' }} {{ $loop->last ? 'next' : '' }} {{ $link['active'] ? 'active' : '' }}">{{ $loop->first ? 'Prev' : ($loop->last ? 'Next' : $link['label']) }}</a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <!-- /Pagination -->
            @endif
        </div>
    @endforeach
</div>

@endsection
