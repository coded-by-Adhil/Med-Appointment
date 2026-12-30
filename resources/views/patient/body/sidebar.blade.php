							<div class="profile-sidebar patient-sidebar profile-sidebar-new">
								<div class="widget-profile pro-widget-content">
									<div class="profile-info-widget">
										<a href="{{ route('patient.setting') }}" class="booking-doc-img">
											<img src="{{ auth()->user()->profilePhotoUrl() ?? asset('backend/assets/img/doctors-dashboard/profile-06.jpg') }}" alt="User Image">
										</a>
										<div class="profile-det-info">
											<h3><a href="{{ route('patient.setting') }}">{{ auth()->user()->name }}</a></h3>
											<div class="patient-details">
												<h5 class="mb-0">Patient ID : PT{{ str_pad(auth()->user()->id, 6, '0', STR_PAD_LEFT) }}</h5>
											</div>
											@if (auth()->user()->date_of_birth)
												<span>{{ auth()->user()->date_of_birth->diff(now())->format('%y years %M Months') }}</span>
											@endif
										</div>
									</div>
								</div>
								<div class="dashboard-widget">
									<nav class="dashboard-menu">
										<ul>
											<li class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
												<a href="{{ route('dashboard') }}">
													<i class="isax isax-category-2"></i>
													<span>Dashboard</span>
												</a>
											</li>
											<li class="{{ request()->routeIs('patient.bookings*') ? 'active' : '' }}">
												<a href="{{ route('patient.bookings') }}">
													<i class="isax isax-calendar-1"></i>
													<span>My Appointments</span>
												</a>
											</li>
											<li>
												<a href="favourites.html">
													<i class="isax isax-star-1"></i>
													<span>Favourites</span>
												</a>
											</li>
											<li>
												<a href="dependent.html">
													<i class="isax isax-user-octagon"></i>
													<span>Dependants</span>
												</a>
											</li>
											<li>
												<a href="medical-records.html">
													<i class="isax isax-note-21"></i>
													<span>Medical Records</span>
												</a>
											</li>
											<li>
												<a href="patient-accounts.html">
													<i class="isax isax-wallet-2"></i>
													<span>Wallet</span>
												</a>
											</li>
											<li>
												<a href="{{ route('patient.invoices') }}">
													<i class="isax isax-document-text"></i>
													<span>Invoices</span>
												</a>
											</li>																																				
											<li>
												<a href="chat.html">
													<i class="isax isax-messages-1"></i>
													<span>Message</span>
													<small class="unread-msg">7</small>
												</a>
											</li>
											<li>
												<a href="medical-details.html">
													<i class="isax isax-note-1"></i>
													<span>Vitals</span>
												</a>
											</li>
											<li class="{{ request()->routeIs('patient.setting', 'patient.change.password') ? 'active' : '' }}">
												<a href="{{ route('patient.setting') }}">
													<i class="isax isax-setting-2"></i>
													<span>Settings</span>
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
