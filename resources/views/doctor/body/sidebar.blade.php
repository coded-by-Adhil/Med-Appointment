<div class="profile-sidebar doctor-sidebar profile-sidebar-new">
        <div class="widget-profile pro-widget-content">
            <div class="profile-info-widget">
                <a href="doctor-profile.html" class="booking-doc-img">
                    <img src="{{ auth()->user()->profilePhotoUrl() ?? asset('backend/assets/img/doctors-dashboard/doctor-profile-img.jpg') }}" alt="User Image">
                </a>
                <div class="profile-det-info">
                    <h3><a href="{{ route('doctor.dashboard') }}">Dr {{ auth()->user()->display_name ?? auth()->user()->name }}</a></h3>
                    @if (auth()->user()->designation)
                    <div class="patient-details">
                        <h5 class="mb-0">{{ auth()->user()->designation }}</h5>
                    </div>
                    @endif
                    @if (auth()->user()->speciality)
                    <span class="badge doctor-role-badge"><i class="fa-solid fa-circle"></i>{{ auth()->user()->speciality->name }}</span>
                    @endif
                </div>
            </div>
        </div>
        <div class="doctor-available-head">
            <div class="input-block input-block-new">
                <label class="form-label">Availability <span class="text-danger">*</span></label>
                <select class="select form-control">
                    <option>I am Available Now</option>
                    <option>Not Available</option>
                </select>
            </div>
        </div>
        <div class="dashboard-widget">
            <nav class="dashboard-menu">
                <ul>
                    <li class="{{ request()->routeIs('doctor.dashboard') ? 'active' : '' }}">
                        <a href="{{ route('doctor.dashboard') }}">
                            <i class="isax isax-category-2"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctor.appointments', ['status' => 'pending']) }}">
                            <i class="isax isax-clipboard-tick"></i>
                            <span>Requests</span>
                            @php($pending = \App\Models\Booking::where('doctor_id', auth()->id())->where('status', \App\Enums\BookingStatus::Pending)->count())
                            @if ($pending)
                                <small class="unread-msg">{{ $pending }}</small>
                            @endif
                        </a>
                    </li>
                    <li class="{{ request()->routeIs('doctor.appointments*') ? 'active' : '' }}">
                        <a href="{{ route('doctor.appointments') }}">
                            <i class="isax isax-calendar-1"></i>
                            <span>Appointments</span>
                        </a>
                    </li>
                    <li>
                        <a href="available-timings.html">
                            <i class="isax isax-calendar-tick"></i>
                            <span>Available Timings</span>
                        </a>
                    </li>
                    <li>
                        <a href="my-patients.html">
                            <i class="fa-solid fa-user-injured"></i>
                            <span>My Patients</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('specialities.services') }}">
                            <i class="isax isax-clock"></i>
                            <span>Specialties & Services</span>
                        </a>
                    </li>
                    <li>
                        <a href="reviews.html">
                            <i class="isax isax-star-1"></i>
                            <span>Reviews</span>
                        </a>
                    </li>
                    <li>
                        <a href="accounts.html">
                            <i class="isax isax-profile-tick"></i>
                            <span>Accounts</span>
                        </a>
                    </li>
                    <li>
                        <a href="invoices.html">
                            <i class="isax isax-document-text"></i>
                            <span>Invoices</span>
                        </a>
                    </li>
                    <li>
                        <a href="doctor-payment.html">
                            <i class="fa-solid fa-money-bill-1"></i>
                            <span>Payout Settings</span>
                        </a>
                    </li>																																				
                    <li>
                        <a href="chat-doctor.html">
                            <i class="isax isax-messages-1"></i>
                            <span>Message</span>
                            <small class="unread-msg">7</small>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctor.profile') }}">
                            <i class="isax isax-setting-2"></i>
                            <span>Profile Settings</span>
                        </a>
                    </li>
                    <li>
                        <a href="social-media.html">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>Social Media</span>
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctor.change.password') }}">
                            <i class="isax isax-key"></i>
                            <span>Change Password</span>
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <a href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                                <i class="isax isax-logout"></i>
                                <span>Logout</span>
                            </a>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </div>