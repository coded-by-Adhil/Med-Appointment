@extends('doctor.body.docotor_master')
@section('doctor')

@include('doctor.dashboard.appointments.flash')

<div class="row">
<div class="col-xl-4 d-flex">
    <div class="dashboard-box-col w-100">
        <div class="dashboard-widget-box">
            <div class="dashboard-content-info">
                <h6>Total Patient</h6>
                <h4>{{ $totalPatients }}</h4>
            </div>
            <div class="dashboard-widget-icon">
                <span class="dash-icon-box"><i class="fa-solid fa-user-injured"></i></span>
            </div>
        </div>
        <div class="dashboard-widget-box">
            <div class="dashboard-content-info">
                <h6>Patients Today</h6>
                <h4>{{ $patientsToday }}</h4>
            </div>
            <div class="dashboard-widget-icon">
                <span class="dash-icon-box"><i class="fa-solid fa-user-clock"></i></span>
            </div>
        </div>
        <div class="dashboard-widget-box">
            <div class="dashboard-content-info">
                <h6>Appointments Today</h6>
                <h4>{{ $appointmentsToday }}</h4>
            </div>
            <div class="dashboard-widget-icon">
                <span class="dash-icon-box"><i class="fa-solid fa-calendar-days"></i></span>
            </div>
        </div>
    </div>							
</div>
<div class="col-xl-8 d-flex">
    <div class="dashboard-card w-100">
        <div class="dashboard-card-head">
            <div class="header-title"><h5>Appointment Requests</h5></div>
            <div class="card-view-link"><a href="{{ route('doctor.appointments') }}">View All</a></div>
        </div>
        <div class="dashboard-card-body">
            @include('doctor.dashboard.appointments.table', ['bookings' => $requests])
        </div>
    </div>
</div>
<div class="col-xl-5 d-flex">
    <div class="dashboard-chart-col w-100">
        <div class="dashboard-card w-100">
            <div class="dashboard-card-head border-0">
                <div class="header-title">
                    <h5>Weekly Overview</h5>
                </div>
                <div class="chart-create-date">
                    <h6>Mar 14 - Mar 21</h6>
                </div>
            </div>
            <div class="dashboard-card-body">
                <div class="chart-tab">
                    <ul class="nav nav-pills product-licence-tab" id="pills-tab2" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="pills-revenue-tab" data-bs-toggle="pill" data-bs-target="#pills-revenue" type="button" role="tab" aria-controls="pills-revenue" aria-selected="false">Revenue</button>
                        </li>	
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="pills-appointment-tab" data-bs-toggle="pill" data-bs-target="#pills-appointment" type="button" role="tab" aria-controls="pills-appointment" aria-selected="true">Appointments</button>
                        </li>	
                    </ul>
                    <div class="tab-content w-100" id="v-pills-tabContent">
                        <div class="tab-pane fade show active" id="pills-revenue" role="tabpanel" aria-labelledby="pills-revenue-tab">
                            <div id="revenue-chart"></div>
                        </div>
                        <div class="tab-pane fade" id="pills-appointment" role="tabpanel" aria-labelledby="pills-appointment-tab">
                            <div id="appointment-chart"></div>

                        </div>
                    </div>

                </div>
            </div>
            
        </div>
        <div class="dashboard-card w-100">
            <div class="dashboard-card-head">
                <div class="header-title">
                    <h5>Recent Patients</h5>
                </div>
                <div class="card-view-link">
                    <a href="my-patients.html">View All</a>
                </div>
            </div>
            <div class="dashboard-card-body">
                <div class="d-flex recent-patient-grid-boxes">
                    <div class="recent-patient-grid">
                        <a href="patient-details.html" class="patient-img">
                            <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-01.jpg') }}" alt="Img">
                        </a>
                        <h5><a href="patient-details.html">Adrian Marshall</a></h5>
                        <span>Patient ID : P0001</span>
                        <div class="date-info">
                            <p>Last Appointment
                                15 Mar 2024</p>
                        </div>
                    </div>
                    <div class="recent-patient-grid">
                        <a href="patient-details.html" class="patient-img">
                            <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-02.jpg') }}" alt="Img">
                        </a>
                        <h5><a href="patient-details.html">Kelly Stevens</a></h5>
                        <span>Patient ID : P0002</span>
                        <div class="date-info">
                            <p>Last Appointment
                                13 Mar 2024</p>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
<div class="col-xl-7 d-flex">
    <div class="dashboard-main-col w-100">
        <div class="upcoming-appointment-card">
            <div class="title-card">
                <h5>Upcoming Appointment</h5>
            </div>
            @if ($nextBooking)
                <div class="upcoming-patient-info">
                    <div class="info-details">
                        <span class="img-avatar"><img src="{{ $nextBooking->patient->photoOrInitialsUrl() }}" alt="Patient"></span>
                        <div class="name-info">
                            <span>#{{ $nextBooking->number }}</span>
                            <h6>{{ $nextBooking->patientName() }}</h6>
                        </div>
                    </div>
                    <div class="date-details">
                        <span>{{ $nextBooking->speciality_name }}</span>
                        <h6>{{ $nextBooking->whenLabel() }}</h6>
                    </div>
                    <div class="circle-bg">
                        <img src="{{ asset('backend/assets/img/bg/dashboard-circle-bg.png') }}" alt="Img">
                    </div>
                </div>
                <div class="appointment-card-footer">
                    <h5><i class="isax {{ $nextBooking->appointment_type->icon() }}"></i>{{ $nextBooking->appointment_type->label() }} Appointment</h5>
                    <div class="btn-appointments">
                        <a href="{{ route('doctor.appointments.show', $nextBooking) }}" class="btn">View Details</a>
                    </div>
                </div>
            @else
                <div class="upcoming-patient-info"><p class="mb-0 text-white">No confirmed appointments yet.</p></div>
            @endif
        </div>
        <div class="dashboard-card w-100">
        <div class="dashboard-card-head">
            <div class="header-title"><h5>Recent Invoices</h5></div>
        </div>
        <div class="dashboard-card-body">
            <div class="table-responsive">
                <table class="table dashboard-table">
                    <tbody>
                        @forelse ($invoices as $booking)
                            <tr>
                                <td><a href="{{ route('doctor.appointments.show', $booking) }}">{{ $booking->patientName() }}</a><br><small>{{ $booking->invoiceNumber() }}</small></td>
                                <td>${{ number_format((float) $booking->total_amount, 2) }}</td>
                                <td>{{ $booking->payment?->statusLabel() }}</td>
                            </tr>
                        @empty
                            <tr><td class="text-center">No invoices yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    </div>
    
</div>
<div class="col-xl-7 d-flex">
    <div class="dashboard-card w-100">
        <div class="dashboard-card-head">
            <div class="header-title">
                <h5>Notifications</h5>
            </div>
            <div class="card-view-link">
                <a href="#">View All</a>
            </div>
        </div>
        <div class="dashboard-card-body">
            <div class="table-responsive">
              <table class="table dashboard-table">
                    <tbody>
                        <tr>
                            <td>
                                <div class="patient-info-profile">
                                    <a href="invoices.html" class="table-avatar">
                                        <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-01.jpg') }}" alt="Img">
                                    </a>
                                    <div class="patient-name-info">
                                        <h5><a href="invoices.html">Adrian</a></h5>
                                        <span>#Apt0001</span>
                    </div>
                </div>
             </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Amount</span>
                    <h6>$450</h6>
                </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Paid On</span>
                    <h6>11 Nov 2024</h6>
                </div>
            </td>	
            <td>
                <div class="apponiment-view d-flex align-items-center">
                    <a href="invoice-view.html"><i class="isax isax-eye4"></i></a>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="patient-info-profile">
                    <a href="#" class="table-avatar">
                         <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-01.jpg') }}" alt="Img">
                    </a>
                    <div class="patient-name-info">
                        <h5><a href="#">Kelly</a></h5>
                        <span>#Apt0002</span>
                    </div>
                </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Paid On</span>
                    <h6>10 Nov 2024</h6>
                </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Amount</span>
                    <h6>$500</h6>
                </div>
            </td>
            <td>
                <div class="apponiment-view d-flex align-items-center">
                    <a href="#"><i class="isax isax-eye4"></i></a>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="patient-info-profile">
                    <a href="#" class="table-avatar">
                         <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-01.jpg') }}" alt="Img">
                    </a>
                    <div class="patient-name-info">
                        <h5><a href="#">Samuel</a></h5>
                        <span>#Apt0003</span>
                    </div>
                     </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Paid On</span>
                    <h6>03 Nov 2024</h6>
                </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Amount</span>
                    <h6>$320</h6>
                </div>
            </td>
            <td>
                <div class="apponiment-view d-flex align-items-center">
                    <a href="#"><i class="isax isax-eye4"></i></a>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="patient-info-profile">
                    <a href="#" class="table-avatar">
                          <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-01.jpg') }}" alt="Img">
                    </a>
                    <div class="patient-name-info">
                        <h5><a href="#">Catherine</a></h5>
                        <span>#Apt0004</span>
                    </div>
                </div>
              </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Paid On</span>
                    <h6>01 Nov 2024</h6>
                </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Amount</span>
                    <h6>$240</h6>
                </div>
            </td>
            <td>
                <div class="apponiment-view d-flex align-items-center">
                    <a href="#"><i class="isax isax-eye4"></i></a>
                </div>
            </td>
        </tr>
        <tr>
            <td>
                <div class="patient-info-profile">
                    <a href="#" class="table-avatar">
                         <img src="{{ asset('backend/assets/img/doctors-dashboard/profile-01.jpg') }}" alt="Img">
                    </a>
                    <div class="patient-name-info">
                        <h5><a href="#">Robert</a></h5>
                        <span>#Apt0005</span>
                    </div>
                </div>

                </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Paid On</span>
                    <h6>28 Oct 2024</h6>
                </div>
            </td>
            <td>
                <div class="appointment-date-created">
                    <span class="paid-text">Amount</span>
                    <h6>$380</h6>
                </div>
            </td>
            <td>
                <div class="apponiment-view d-flex align-items-center">
                    <a href="#"><i class="isax isax-eye4"></i></a>
                </div>
            </td>
        </tr>
    </tbody>
</table>
                </div>
            </div>
        </div>
        
    </div>
</div>
</div>

@endsection