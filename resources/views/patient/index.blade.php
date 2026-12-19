@extends('patient.body.patient_master')
@section('patient')

							<div class="dashboard-header">
								<h3>Dashboard</h3>
								<ul class="header-list-btns">
									<li>
										<div class="dropdown header-dropdown">
											<a class="dropdown-toggle" data-bs-toggle="dropdown" href="javascript:void(0);">
												<img src="{{ asset('backend/assets/img/doctors-dashboard/profile-06.jpg') }}" class="avatar dropdown-avatar" alt="Img">
												{{ auth()->user()->first_name }}
											</a>
											<div class="dropdown-menu dropdown-menu-end">
												<a href="javascript:void(0);" class="dropdown-item">
													<img src="{{ asset('backend/assets/img/doctors-dashboard/profile-06.jpg') }}" class="avatar dropdown-avatar" alt="Img">
													{{ auth()->user()->first_name }}
												</a>
												<a href="javascript:void(0);" class="dropdown-item">
													<img src="{{ asset('backend/assets/img/doctors-dashboard/profile-08.jpg') }}" class="avatar dropdown-avatar" alt="Img">
													Laura
												</a>
												<a href="javascript:void(0);" class="dropdown-item">
													<img src="{{ asset('backend/assets/img/doctors-dashboard/profile-07.jpg') }}" class="avatar dropdown-avatar" alt="Img">
													Mathew
												</a>
											</div>
										</div>
									</li>
								</ul>								
							</div>
							<div class="row">
								<div class="col-xl-8 d-flex">
									<div class="dashboard-card w-100">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5>Health Records</h5>
											</div>											
										</div>
										<div class="dashboard-card-body">
											<div class="row">
												<div class="col-sm-7">
													<div class="row">
														<div class="col-lg-6">
															<div class="health-records icon-orange">
																<span><i class="fa-solid fa-heart"></i>Heart Rate</span>
																<h3>140 Bpm <sup> 2%</sup></h3>
															</div>
														</div>
														<div class="col-lg-6">
															<div class="health-records icon-amber">
																<span><i class="fa-solid fa-temperature-high"></i>Body Temprature</span>
																<h3>37.5 C</h3>
															</div>
														</div>
														<div class="col-lg-6">
															<div class="health-records icon-dark-blue">
																<span><i class="fa-solid fa-notes-medical"></i>Glucose Level</span>
																<h3>70 - 90<sup> 6%</sup></h3>
															</div>
														</div>
														<div class="col-lg-6">
															<div class="health-records icon-blue">
																<span><i class="fa-solid fa-highlighter"></i>SPo2</span>
																<h3>96%</h3>
															</div>
														</div>
														<div class="col-lg-6">
															<div class="health-records icon-red">
																<span><i class="fa-solid fa-syringe"></i>Blood Pressure</span>
																<h3>100 mg/dl<sup> 2%</sup></h3>
															</div>
														</div>
														<div class="col-lg-6">
															<div class="health-records icon-purple">
																<span><i class="fa-solid fa-user-pen"></i>BMI </span>
																<h3>20.1 kg/m2</h3>
															</div>
														</div>
														<div class="col-md-12">
															<div class="report-gen-date">
																<p>Report generated on last visit : 25 Mar 2024 <span><i class="fa-solid fa-copy"></i></span></p>
															</div>
															
														</div>
													</div>
												</div>
												<div class="col-sm-5">
													<div class="chart-over-all-report">
														<h6>Overall Report</h6>
														<div class="circle-bar circle-bar3 report-chart">
															<div class="circle-graph3" data-percent="66">
																<p>Last visit
																	25 Mar 2024</p>
															</div>
														</div>
														<span class="health-percentage">Your health is 95% Normal</span>
														<a href="medical-details.html" class="btn btn-dark w-100 rounded-pill">View Details<i class="fa-solid fa-chevron-right ms-2"></i></a>
													</div>													
												</div>
											</div>
										</div>
										
									</div>
								</div>
								<div class="col-xl-4 d-flex">
									<div class="favourites-dashboard w-100">
										<div class="book-appointment-head">
											<h3><span>Book a new</span>Appointment</h3>
											<span class="add-icon"><a href="search.html"><i class="fa-solid fa-circle-plus"></i></a></span>
										</div>
										<div class="dashboard-card w-100">
											<div class="dashboard-card-head">
												<div class="header-title">
													<h5>Favourites</h5>
												</div>
												<div class="card-view-link">
													<a href="favourites.html">View All</a>
												</div>
											</div>
											<div class="dashboard-card-body">
												<div class="doctor-fav-list">
													<div class="doctor-info-profile">
														<a href="#" class="table-avatar">
															<img src="{{ asset('backend/assets/img/doctors-dashboard/doctor-profile-img.jpg') }}" alt="Img">
														</a>
														<div class="doctor-name-info">
															<h5><a href="#">Dr. Edalin</a></h5>
															<span>Endodontists</span>
														</div>
													</div>
													<a href="#" class="cal-plus-icon"><i class="isax isax-calendar5"></i></a>
												</div>
												<div class="doctor-fav-list">
													<div class="doctor-info-profile">
														<a href="#" class="table-avatar">
															<img src="{{ asset('backend/assets/img/doctors/doctor-thumb-11.jpg') }}" alt="Img">
														</a>
														<div class="doctor-name-info">
															<h5><a href="#">Dr. Maloney</a></h5>
															<span>Cardiologist</span>
														</div>
													</div>
													<a href="#" class="cal-plus-icon"><i class="isax isax-calendar5"></i></a>
												</div>
												<div class="doctor-fav-list">
													<div class="doctor-info-profile">
														<a href="#" class="table-avatar">
															<img src="{{ asset('backend/assets/img/doctors/doctor-14.jpg') }}" alt="Img">
														</a>
														<div class="doctor-name-info">
															<h5><a href="#">Dr. Wayne </a></h5>
															<span>Dental Specialist</span>
														</div>
													</div>
													<a href="#" class="cal-plus-icon"><i class="isax isax-calendar5"></i></a>
												</div>
												<div class="doctor-fav-list">
													<div class="doctor-info-profile">
														<a href="#" class="table-avatar">
															<img src="{{ asset('backend/assets/img/doctors/doctor-15.jpg') }}" alt="Img">
														</a>
														<div class="doctor-name-info">
															<h5><a href="#">Dr. Marla</a></h5>
															<span>Endodontists</span>
														</div>
													</div>
													<a href="#" class="cal-plus-icon"><i class="isax isax-calendar5"></i></a>
												</div>
											</div>
											
										</div>
									</div>								
								</div>
							</div>
							<div class="row">
								<div class="col-xl-5 d-flex flex-column">
									<div class="dashboard-card flex-fill">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5>Appointment</h5>
											</div>
											<div class="card-view-link">
												<div class="owl-nav slide-nav text-end nav-control"></div>
											</div>
										</div>
										<div class="dashboard-card-body">
											<div class="apponiment-dates">
												<ul class="appointment-calender-slider owl-carousel">
													<li>
														<a href="#">
															<h5>19 <span>Mon</span></h5>
														</a>
													</li>
													<li>
														<a href="#">
															<h5>20 <span>Mon</span></h5>
														</a>
													</li>
													<li>
														<a href="#" class="available-date">
															<h5>21 <span>Tue</span></h5>
														</a>
													</li>
													<li>
														<a href="#" class="available-date">
															<h5>22 <span>Wed</span></h5>
														</a>
													</li>
													<li>
														<a href="#">
															<h5>23 <span>Thu</span></h5>
														</a>
													</li>
													<li>
														<a href="#">
															<h5>24 <span>Fri</span></h5>
														</a>
													</li>
													<li>
														<a href="#">
															<h5>25 <span>Sat</span></h5>
														</a>
													</li>
												</ul>
												<div class="appointment-dash-card">
													<div class="doctor-fav-list">
														<div class="doctor-info-profile">
															<a href="#" class="table-avatar">
																<img src="{{ asset('backend/assets/img/doctors-dashboard/doctor-profile-img.jpg') }}" alt="Img">
															</a>
															<div class="doctor-name-info">
																<h5><a href="#">Dr.Edalin Hendry</a></h5>
																<span class="fs-12 fw-medium">Dentist</span>
															</div>
														</div>
														<a href="#" class="cal-plus-icon"><i class="isax isax-hospital5"></i></a>
													</div>
													<div class="date-time">
														<p><i class="isax isax-clock5"></i>21 Mar 2024 - 10:30 PM </p>
													</div>
													<div class="card-btns gap-3">
														<a href="chat.html" class="btn btn-md btn-light rounded-pill"><i class="isax isax-messages-25"></i>Chat Now</a>
														<a href="patient-appointments.html" class="btn  btn-md btn-primary-gradient rounded-pill"><i class="isax isax-calendar-tick5"></i>Attend</a>
													</div>
												</div>
												<div class="appointment-dash-card">
													<div class="doctor-fav-list">
														<div class="doctor-info-profile">
															<a href="#" class="table-avatar">
																<img src="{{ asset('backend/assets/img/doctors/doctor-17.jpg') }}" alt="Img">
															</a>
															<div class="doctor-name-info">
																<h5><a href="#">Dr.Juliet Gabriel</a></h5>
																<span class="fs-12 fw-medium">Cardiologist</span>
															</div>
														</div>
														<a href="#" class="cal-plus-icon"><i class="isax isax-video5"></i></a>
													</div>
													<div class="date-time">
														<p><i class="isax isax-clock5"></i>22 Mar 2024 - 10:30 PM  </p>
													</div>
													<div class="card-btns gap-3">
														<a href="chat.html" class="btn btn-md btn-light rounded-pill"><i class="isax isax-messages-25"></i>Chat Now</a>
														<a href="patient-appointments.html" class="btn  btn-md btn-primary-gradient rounded-pill"><i class="isax isax-calendar-tick5"></i>Attend</a>
													</div>
												</div>
											</div>
										</div>
										
									</div>
									<div class="dashboard-card flex-fill">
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
																<div class="table-noti-info">
																	<div class="table-noti-icon color-violet">
																		<i class="fa-solid fa-bell"></i>
																	</div>
																	
																	<div class="table-noti-message">
																		<h6><a href="#">Booking Confirmed on <span> 21 Mar 2024 </span> 10:30 AM</a></h6>
																		<span class="message-time">Just Now</span>
																	</div>
																</div>
															</td>
															
														</tr>
														<tr>
															<td>
																<div class="table-noti-info">
																	<div class="table-noti-icon color-blue">
																		<i class="fa-solid fa-star"></i>
																	</div>
																	
																	<div class="table-noti-message">
																		<h6><a href="#">You have a  <span> New </span> Review for your Appointment </a></h6>
																		<span class="message-time">5 Days ago</span>
																	</div>
																</div>
															</td>
														</tr>
														<tr>
															<td>
																<div class="table-noti-info">
																	<div class="table-noti-icon color-red">
																		<i class="isax isax-calendar-tick5"></i>
																	</div>
																	
																	<div class="table-noti-message">
																		<h6><a href="#">You have Appointment with <span> Ahmed </span> by 01:20 PM </a></h6>
																		<span class="message-time">12:55 PM</span>
																	</div>
																</div>
															</td>
														</tr>
														<tr>
															<td>
																<div class="table-noti-info">
																	<div class="table-noti-icon color-yellow">
																		<i class="fa-solid fa-money-bill-1-wave"></i>
																	</div>
																	
																	<div class="table-noti-message">
																		<h6><a href="#">Sent an amount of <span> $200 </span> for an Appointment  by 01:20 PM </a></h6>
																		<span class="message-time">2 Days ago</span>
																	</div>
																</div>
															</td>
														</tr>
														<tr>
															<td>
																<div class="table-noti-info">
																	<div class="table-noti-icon color-blue">
																		<i class="fa-solid fa-star"></i>
																	</div>
																	
																	<div class="table-noti-message">
																		<h6><a href="#">You have a  <span> New </span> Review for your Appointment </a></h6>
																		<span class="message-time">5 Days ago</span>
																	</div>
																</div>
															</td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
										
									</div>
								</div>
								<div class="col-xl-7 d-flex flex-column">
									<div class="dashboard-card flex-fill">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5>Analytics</h5>
											</div>
											<div class="dropdown-links d-flex align-items-center flex-wrap">													
												<div class="dropdown header-dropdown header-dropdown-two">
													<a class="dropdown-toggle" data-bs-toggle="dropdown" href="javascript:void(0);">
														Mar 14 - Mar 21
													</a>
													<div class="dropdown-menu dropdown-menu-end">
														<a href="javascript:void(0);" class="dropdown-item">
															This Week
														</a>
														<a href="javascript:void(0);" class="dropdown-item">
															This Month
														</a>
														<a href="javascript:void(0);" class="dropdown-item">
															This Year
														</a>
													</div>
												</div>
											</div>
											
										</div>
										<div class="dashboard-card-body pb-1">
											<div class="chart-tabs">
												<ul class="nav" role="tablist">
													<li class="nav-item" role="presentation">
														<a class="nav-link active" href="#" data-bs-toggle="tab" data-bs-target="#heart-rate" aria-selected="false" role="tab" tabindex="-1">Heart Rate</a>
													</li>	
													<li class="nav-item" role="presentation">
														<a class="nav-link " href="#" data-bs-toggle="tab" data-bs-target="#blood-pressure" aria-selected="true" role="tab">Blood Pressure</a>
													</li>
												</ul>
											</div>
											<div class="tab-content pt-0">

												<!-- Chart -->
												<div class="tab-pane fade active show" id="heart-rate" role="tabpanel">
													<div id="heart-rate-chart"></div>
												</div>
												<!-- /Chart -->
				
												<!-- Chart -->								
												<div class="tab-pane fade" id="blood-pressure" role="tabpanel">
													<div id="blood-pressure-chart"></div>
												</div>
												<!-- /Chart -->			
											</div>
										</div>
									</div>
									<div class="dashboard-card flex-fill">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5>Past Appointments</h5>
											</div>
											<div class="card-view-link">
												<div class="owl-nav slide-nav2 text-end nav-control"></div>
											</div>
										</div>
										<div class="dashboard-card-body">
											<div class="past-appointments-slider owl-carousel">
												<div class="appointment-dash-card past-appointment mt-0">
													<div class="doctor-fav-list">
														<div class="doctor-info-profile">
															<a href="#" class="table-avatar">
																<img src="{{ asset('backend/assets/img/doctors-dashboard/doctor-profile-img.jpg') }}" alt="Img">
															</a>
															<div class="doctor-name-info">
																<h5><a href="#">Dr.Edalin Hendry</a></h5>
																<span>Dental Specialist</span>
															</div>
														</div>
														<span class="bg-orange badge"><i class="isax isax-video5 me-1"></i>30 Min</span>
													</div>
													<div class="appointment-date-info">
														<h6>Thursday, Mar 2024</h6>
														<ul>
															<li>
																<span><i class="isax isax-clock5"></i></span>Time : 04:00 PM - 04:30 PM (30 Min)
															</li>
															<li>
																<span><i class="isax isax-location5"></i></span>Newyork, United States
															</li>
														</ul>
													</div>
													<div class="card-btns">
														<a href="patient-appointments.html" class="btn btn-md btn-outline-primary ms-0 me-3 rounded-pill">Reschedule</a>
														<a href="patient-appointment-details.html" class="btn btn-md btn-primary-gradient rounded-pill">View Details</a>
													</div>
												</div>
												<div class="appointment-dash-card past-appointment mt-0">
													<div class="doctor-fav-list">
														<div class="doctor-info-profile">
															<a href="#" class="table-avatar">
																<img src="{{ asset('backend/assets/img/doctors/doctor-17.jpg') }}" alt="Img">
															</a>
															<div class="doctor-name-info">
																<h5><a href="#">Dr.Juliet Gabriel</a></h5>
																<span>Cardiologist</span>
															</div>
														</div>
														<span class="bg-orange badge"><i class="isax isax-video5 me-1"></i>30 Min</span>
													</div>
													<div class="appointment-date-info">
														<h6>Friday, Mar 2024</h6>
														<ul>
															<li>
																<span><i class="isax isax-clock5"></i></span>Time : 03:00 PM - 03:30 PM (30 Min)
															</li>
															<li>
																<span><i class="isax isax-location5"></i></span>Newyork, United States
															</li>
														</ul>
													</div>
													<div class="card-btns">
														<a href="patient-appointments.html" class="btn btn-md btn-outline-primary ms-0 me-3 rounded-pill">Reschedule</a>
														<a href="medical-details.html" class="btn btn-md btn-primary-gradient rounded-pill">View Details</a>
													</div>
												</div>
											</div>
										</div>
									</div>
									<div class="dashboard-card flex-fill">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5>Dependant</h5>
											</div>
											<div class="card-view-link">
												<a href="#" class="add-new" data-bs-toggle="modal" data-bs-target="#add_dependent"><i class="fa-solid fa-circle-plus me-1"></i>Add New</a>
												<a href="dependent.html">View All</a>
											</div>
										</div>
										<div class="dashboard-card-body">
											<div class="doctor-fav-list">
												<div class="doctor-info-profile">
													<a href="#" class="table-avatar">
														<img src="{{ asset('backend/assets/img/patients/patient-20.jpg') }}" alt="Img">
													</a>
													<div class="doctor-name-info">
														<h5><a href="#">Laura</a></h5>
														<span>Mother - 58 years 20 days</span>
													</div>
												</div>
												<div class="d-flex align-items-center">
													<a href="#" class="cal-plus-icon me-2"><i class="isax isax-calendar5"></i></a>
													<a href="dependent.html" class="cal-plus-icon"><i class="isax isax-eye4"></i></a>
												</div>
											</div>
											<div class="doctor-fav-list">
												<div class="doctor-info-profile">
													<a href="#" class="table-avatar">
														<img src="{{ asset('backend/assets/img/patients/patient-21.jpg') }}" alt="Img">
													</a>
													<div class="doctor-name-info">
														<h5><a href="#">Mathew</a></h5>
														<span>Father - 59 years 15 days</span>
													</div>
												</div>
												<div class="d-flex align-items-center">
													<a href="#" class="cal-plus-icon me-2"><i class="isax isax-calendar5"></i></a>
													<a href="dependent.html" class="cal-plus-icon"><i class="isax isax-eye4"></i></a>
												</div>
											</div>
										</div>
										
									</div>									
								</div>
							</div>
							<div class="row">
								<div class="col-xl-12 d-flex">
									<div class="dashboard-card w-100">
										<div class="dashboard-card-head">
											<div class="header-title">
												<h5>Reports</h5>
											</div>											
										</div>
										<div class="dashboard-card-body">
											<div class="account-detail-table">
												<!-- Tab Menu -->
												<nav class="patient-dash-tab border-0 pb-0">
												   <ul class="nav nav-tabs-bottom">
													    <li class="nav-item">
														   <a class="nav-link active" href="#appoint-tab" data-bs-toggle="tab">Appointments</a>
													    </li>
													    <li class="nav-item">
														   <a class="nav-link" href="#medical-tab" data-bs-toggle="tab">Medical Records</a>
													    </li>
													    <li class="nav-item">
															<a class="nav-link" href="#prsc-tab" data-bs-toggle="tab">Prescriptions</a>
													    </li>
														<li class="nav-item">
															<a class="nav-link" href="#invoice-tab" data-bs-toggle="tab">Invoices</a>
														</li>
												   </ul>
											   </nav>
											   <!-- /Tab Menu -->
											   
											   <!-- Tab Content -->
											   <div class="tab-content pt-0">
												   
												   <!-- Appointments Tab -->
												   <div id="appoint-tab" class="tab-pane fade show active">
													<div class="custom-new-table">
														<div class="table-responsive">
															<table class="table table-hover table-center mb-0">
																<thead>
																	<tr>
																		<th>ID</th>
																		<th>Doctor</th>
																		<th>Date</th>
																		<th>Type</th>
																		<th>Status</th>
																	</tr>
																</thead>
																<tbody>
																	<tr>
																		<td>
																			<a href="javascript:void(0);"><span class="link-primary">#AP1236</span></a>
																		</td>
																		<td>
																			<h2 class="table-avatar">
																				<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																					<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-24.jpg') }}" alt="User Image">
																				</a>
																				<a href="doctor-profile.html">Dr. Robert Womack</a>
																			</h2>
																		</td>
																		<td>21 Mar 2024, 10:30 AM</td>
																		<td>Video call</td>
																		<td>
																			<span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i class="fa-solid fa-circle me-1 fs-5"></i>Upcoming</span>
																		</td>
																	</tr>
																	<tr>
																		<td>
																			<a href="javascript:void(0);"><span class="link-primary">#AP3656</span></a>
																		</td>	
																		<td>
																			<h2 class="table-avatar">
																				<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																					<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-23.jpg') }}" alt="User Image">
																				</a>
																				<a href="doctor-profile.html">Dr. Patricia Cassidy</a>
																			</h2>
																		</td>
																		<td>28 Mar 2024, 11:40 AM</td>	
																	 <td>Clinic Visit</td>
																	 <td>
																		<span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i class="fa-solid fa-circle me-1 fs-5"></i>Completed</span>
																	 </td>
																 </tr>
																 <tr>
																	 <td>
																		<a href="javascript:void(0);"><span class="link-primary">#AP1246</span></a>
																	 </td>	
																	 <td>
																		 <h2 class="table-avatar">
																			 <a href="doctor-profile.html" class="avatar avatar-sm me-2">
																				 <img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-22.jpg') }}" alt="User Image">
																			 </a>
																			 <a href="doctor-profile.html">Dr. Kevin Evans</a>
																		 </h2>
																	 </td>
																	 <td>02 Apr 2024, 09:20 AM</td>	
																	 <td>Audio Call</td>
																	 <td>
																		<span class="badge badge-xs p-2 badge-soft-success inline-flex align-items-center"><i class="fa-solid fa-circle me-1 fs-5"></i>Completed</span>
																	 </td>
																 </tr>
																 <tr>
																	 <td>
																		<a href="javascript:void(0);"><span class="link-primary">#AP6985</span></a> 
																	 </td>
																	 <td>
																		 <h2 class="table-avatar">
																			 <a href="doctor-profile.html" class="avatar avatar-sm me-2">
																				 <img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-25.jpg') }}" alt="User Image">
																			 </a>
																			 <a href="doctor-profile.html">Dr. Lisa Keating</a>
																		 </h2>
																	 </td>
																	 <td>15 Apr 2024, 04:10 PM</td>		
																	 <td>Clinic Visit</td>
																	 <td>
																		<span class="badge badge-xs p-2 badge-soft-danger inline-flex align-items-center"><i class="fa-solid fa-circle me-1 fs-5"></i>Cancelled</span>
																	 </td>
																 </tr>
																 <tr>
																	 <td>
																		<a href="javascript:void(0);"><span class="link-primary">#AP3659</span></a>
																	 </td>	
																	 <td>
																		 <h2 class="table-avatar">
																			 <a href="doctor-profile.html" class="avatar avatar-sm me-2">
																				 <img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-26.jpg') }}" alt="User Image">
																			 </a>
																			 <a href="doctor-profile.html">Dr. John Hammer</a>
																		 </h2>
																	 </td>
																	 <td>10 May 2024, 06:00 PM</td>	
																	 <td>Video Call</td>
																	 <td>
																		<span class="badge badge-xs p-2 badge-soft-purple inline-flex align-items-center"><i class="fa-solid fa-circle me-1 fs-5"></i>Upcoming</span>
																	 </td>
																 </tr>
																</tbody>
															</table>
														</div>
													</div>
												   </div>
												   <!-- /Appointments Tab -->
												   
												   <!-- Medical Records Tab -->
												   <div class="tab-pane fade" id="medical-tab">
														<div class="custom-table">
															<div class="table-responsive">
																<table class="table table-center mb-0">
																	<thead>
																		<tr>
																			<th>ID</th>
																			<th>Name</th>
																			<th>Date</th>
																			<th>Record For</th>
																			<th>Comments</th>
																			<th>Action</th>
																		</tr>
																	</thead>
																	<tbody>
																		<tr>
																			<td><a href="javascript:void(0);" class="link-primary">#MR1236</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon">Electro cardiography</a>
																			</td>
																			<td>24 Mar 2024</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="paitent-details.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors-dashboard/profile-06.jpg') }}" alt="User Image">
																					</a>
																					<a href="paitent-details.html">Hendrita Clark</a>
																				</h2>
																			</td>
																			<td>Take Good Rest</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);"  data-bs-toggle="modal" data-bs-target="#view_report">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="javascript:void(0);" class="link-primary">#MR3656</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon">Complete Blood Count</a>
																			</td>
																			<td>10 Apr 2024</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="paitent-details.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/dependent/dependent-01.jpg') }}" alt="User Image">
																					</a>
																					<a href="paitent-details.html">Laura Stewart</a>
																				</h2>
																			</td>
																			<td>Stable, no change</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);"  data-bs-toggle="modal" data-bs-target="#view_report">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="javascript:void(0);" class="link-primary">#MR1246</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon">Blood Glucose Test</a>
																			</td>
																			<td>19 Apr 2024</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="paitent-details.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/dependent/dependent-02.jpg') }}" alt="User Image">
																					</a>
																					<a href="paitent-details.html">Mathew Charles </a>
																				</h2>
																			</td>
																			<td>All Clear</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);"  data-bs-toggle="modal" data-bs-target="#view_report">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="javascript:void(0);" class="link-primary">#MR6985</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon">Liver Function Tests</a>
																			</td>
																			<td>27 Apr 2024</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="paitent-details.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/dependent/dependent-03.jpg') }}" alt="User Image">
																					</a>
																					<a href="paitent-details.html">Christopher Joseph</a>
																				</h2>
																			</td>
																			<td>Stable, no change</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);"  data-bs-toggle="modal" data-bs-target="#view_report">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td ><a href="#" class="link-primary">#MR3659</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon">Blood Cultures</a>
																			</td>
																			<td>10 May  2024</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="paitent-details.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/dependent/dependent-04.jpg') }}" alt="User Image">
																					</a>
																					<a href="paitent-details.html">Elisa Salcedo</a>
																				</h2>
																			</td>
																			<td>Take Good Rest</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);"  data-bs-toggle="modal" data-bs-target="#view_report">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																	</tbody>
																</table>
															</div>
														</div>
												   </div>
												   <!-- /Medical Records Tab -->

												    <!-- Prescriptions Tab -->
												   <div class="tab-pane fade" id="prsc-tab">
														<div class="custom-table">
															<div class="table-responsive">
																<table class="table table-center mb-0">
																	<thead>
																		<tr>
																			<th>ID</th>
																			<th>Name</th>
																			<th>Date</th>
																			<th>Prescriped By</th>
																			<th>Action</th>
																		</tr>
																	</thead>
																	<tbody>
																		<tr>
																			<td class="link-primary"><a href="#"  data-bs-toggle="modal" data-bs-target="#view_prescription">#P1236</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon prescription">Prescription</a>
																			</td>
																			<td>21 Mar 2024, 10:30 AM</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-02.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Edalin Hendry</a>
																				</h2>
																			</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#view_prescription">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>	
																			<td class="link-primary"><a href="#"  data-bs-toggle="modal" data-bs-target="#view_prescription">#P3656</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon prescription">Prescription</a>
																			</td>
																			<td>28 Mar 2024, 11:40 AM</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-05.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">John Homes</a>
																				</h2>
																			</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#view_prescription">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>	
																			<td class="link-primary"><a href="#"  data-bs-toggle="modal" data-bs-target="#view_prescription">#P1246</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon prescription">Prescription</a>
																			</td>
																			<td>11 Apr 2024, 09:00 AM</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-03.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Shanta Neill</a>
																				</h2>
																			</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#view_prescription">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>														
																			<td class="link-primary"><a href="#"  data-bs-toggle="modal" data-bs-target="#view_prescription">#P6985</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon prescription">Prescription</a>
																			</td>
																			<td>15 Apr 2024, 02:30 PM</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-08.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Anthony Tran</a>
																				</h2>
																			</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#view_prescription">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>														
																			<td class="link-primary"><a href="#" data-bs-toggle="modal" data-bs-target="#view_prescription">#P3659</a></td>
																			<td>
																				<a href="javascript:void(0);" class="lab-icon prescription">Prescription</a>
																			</td>
																			<td>23 Apr 2024, 06:40 PM</td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-01.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Susan Lingo</a>
																				</h2>
																			</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#view_prescription">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);">
																						<i class="isax isax-import"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																	</tbody>
																</table>
															</div>
														</div>
												   </div>
												    <!-- Prescriptions Tab -->

													 <!--Invoices Tab -->
												   <div class="tab-pane fade" id="invoice-tab">
														<div class="custom-table">
															<div class="table-responsive">
																<table class="table table-center mb-0">
																	<thead>
																		<tr>
																			<th>ID</th>
																			<th>Doctor</th>
																			<th>Appointment Date</th>
																			<th>Booked on</th>
																			<th>Amount</th>
																			<th>Action</th>
																		</tr>
																	</thead>
																	<tbody>
																		<tr>
																			<td><a href="#" data-bs-toggle="modal" data-bs-target="#invoice_view" class="link-primary">#INV1236</a></td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-21.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Edalin Hendry</a>
																				</h2>
																			</td>
																			<td>24 Mar 2024</td>
																			<td>21 Mar 2024</td>
																			<td>$300</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#invoice_view">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="#" data-bs-toggle="modal" data-bs-target="#invoice_view" class="link-primary">#NV3656</a></td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-13.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">John Homes</a>
																				</h2>
																			</td>
																			<td>17 Mar 2024</td>
																			<td>14 Mar 2024</td>
																			<td>$450</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#invoice_view">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="#" data-bs-toggle="modal" data-bs-target="#invoice_view" class="link-primary">#INV1246</a></td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-03.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Shanta Neill</a>
																				</h2>
																			</td>
																			<td>11 Mar 2024</td>
																			<td>07 Mar 2024</td>
																			<td>$250</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#invoice_view">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="#" data-bs-toggle="modal" data-bs-target="#invoice_view" class="link-primary">#INV6985</a></td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-08.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Anthony Tran</a>
																				</h2>
																			</td>
																			<td>26 Feb 2024</td>
																			<td>23 Feb 2024</td>
																			<td>$320</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#invoice_view">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																		<tr>
																			<td><a href="#" data-bs-toggle="modal" data-bs-target="#invoice_view"  class="link-primary">#INV3659</a></td>
																			<td>
																				<h2 class="table-avatar">
																					<a href="doctor-profile.html" class="avatar avatar-sm me-2">
																						<img class="avatar-img rounded-3" src="{{ asset('backend/assets/img/doctors/doctor-thumb-01.jpg') }}" alt="User Image">
																					</a>
																					<a href="doctor-profile.html">Susan Lingo</a>
																				</h2>
																			</td>
																			<td>18 Feb 2024</td>
																			<td>15 Feb 2024</td>
																			<td>$480</td>
																			<td>
																				<div class="action-item">
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#invoice_view">
																						<i class="isax isax-link-2"></i>
																					</a>
																					<a href="javascript:void(0);" data-bs-toggle="modal" data-bs-target="#delete_modal">
																						<i class="isax isax-trash"></i>
																					</a>
																				</div>
																			</td>
																		</tr>
																	</tbody>
																</table>
															</div>
														</div>
												   </div>
												    <!-- Invoices Tab -->
													   
											   </div>
											   <!-- Tab Content -->
										   </div>
										</div>
									</div>
								</div>
							</div>

@endsection

@section('modals')
		<!-- Add Dependent Modal-->
		<div class="modal fade custom-modals" id="add_dependent">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h3 class="modal-title">Add Dependant</h3>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="fa-solid fa-xmark"></i>
						</button>
					</div>
					<form action="#">					
						<div class="add-dependent">
							<div class="modal-body">
								<div class="row">
									<div class="col-md-12">
										<div class="form-wrap pb-0">
											<div class="change-avatar img-upload">
												<div class="profile-img">
													<i class="fa-solid fa-file-image"></i>
												</div>
												<div class="upload-img">
													<h5>Profile Image</h5>
													<div class="imgs-load d-flex align-items-center">
														<div class="change-photo">
															Upload New 
															<input type="file" class="upload">
														</div>
														<a href="#" class="upload-remove">Remove</a>
													</div>
													<p>Your Image should Below 4 MB, Accepted format jpg,png,svg</p>
												</div>			
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-wrap">
											<label class="col-form-label">Name</label>
											<input type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-wrap">
											<label class="col-form-label">Relationship</label>
											<input type="text" class="form-control">
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-wrap">
											<label class="col-form-label">DOB <span class="text-danger">*</span></label>
											<div class="form-icon">
												<input type="text" class="form-control datetimepicker">
												<span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="form-wrap">
											<label class="col-form-label">Select Gender</label>
											<select class="select">
												<option>Select</option>
												<option>Male</option>
												<option>Female</option>
											</select>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">					
							<div class="modal-btn text-end">
								<a href="#" class="btn btn-gray" data-bs-toggle="modal" data-bs-dismiss="modal">Cancel</a>
								<button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
							</div>
						</div>
					</form>
				</div>
			</div>
		</div>
		<!-- /Add Dependent Modal-->

		<!--View Invoice -->
		<div class="modal fade custom-modals" id="invoice_view">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h3 class="modal-title">View Invoice</h3>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="fa-solid fa-xmark"></i>
						</button>
					</div>				
					<div class="modal-body pb-0">
						<div class="prescribe-download">
							<h5>21 Mar  2024</h5>
							<ul>
								<li><a href="javascript:void(0);" class="print-link"><i class="isax isax-printer"></i></a></li>
								<li><a href="#" class="btn btn-md btn-primary-gradient rounded-pill">Download</a></li>
							</ul>							
						</div>
						<div class="view-prescribe invoice-content mb-0">
							<div class="invoice-item">
								<div class="row">
									<div class="col-md-6">
										<div class="invoice-logo">
											<img src="{{ asset('backend/assets/img/logo.svg') }}" alt="logo">
										</div>
									</div>
									<div class="col-md-6">
										<p class="invoice-details">
											Invoice No : <span> #INV005</span><br>
											Issued: <span>21 Mar 2024</span>
										</p>
									</div>
								</div>
							</div>
							
							<!-- Invoice Item -->
							<div class="invoice-item">
								<div class="row">
									<div class="col-md-4">
										<div class="invoice-info">
											<h6 class="customer-text">Billing From</h6>
											<p class="invoice-details invoice-details-two">
												Edalin Hendry <br>
												806 Twin Willow Lane, <br>
												Newyork, USA <br>
											</p>
										</div>
									</div>
									<div class="col-md-4">
										<div class="invoice-info">
											<h6 class="customer-text">Billing To</h6>
											<p class="invoice-details invoice-details-two">
												Richard Wilson <br>
												299 Star Trek Drive<br>
												Florida, 32405, USA<br>
											</p>
										</div>
									</div>
									<div class="col-md-4">
										<div class="invoice-info invoice-info2">
											<h6 class="customer-text">Payment Method</h6>
											<p class="invoice-details">
												Debit Card <br>
												XXXXXXXXXXXX-2541<br>
												HDFC Bank<br>
											</p>
										</div>
									</div>
								</div>
							</div>
							<!-- /Invoice Item -->
							
							<!-- Invoice Item -->
							<div class="invoice-item invoice-table-wrap">
								<div class="row">
									<div class="col-md-12">
										<h6>Invoice Details</h6>
										<div class="invoice-table">
											<div class="table-responsive">
												<table class="table table-bordered">
													<thead>
														<tr>
															<th>Description</th>
															<th>Quatity</th>
															<th>VAT</th>
															<th>Total</th>
														</tr>
													</thead>
													<tbody>
														<tr>
															<td class="text-gray-9">General Consultation</td>
															<td>1</td>
															<td>$0</td>
															<td>$150</td>
														</tr>
														<tr>
															<td class="text-gray-9">Video Call</td>
															<td>1</td>
															<td>$0</td>
															<td>$100</td>
														</tr>
													</tbody>
												</table>
											</div>
										</div>
									</div>
									<div class="col-md-6 col-xl-4 ms-auto">
										<div class="table-responsive">
											<table class="invoice-table-two table">
												<tbody>
												<tr>
													<th>Subtotal:</th>
													<td><span>$350</span></td>
												</tr>
												<tr>
													<th>Discount:</th>
													<td><span>-10%</span></td>
												</tr>
												<tr>
													<th>Total Amount:</th>
													<td><span>$315</span></td>
												</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<!-- /Invoice Item -->
							
							<!-- Invoice Information -->
							<div class="other-info mb-0">
								<h6 class="mb-2">Other information</h6>
								<p class="text-gray-9 mb-0">An account of the present illness, which includes the circumstances surrounding the onset of recent health changes and the chronology of subsequent events that have led the patient to seek medicine</p>
							</div>
							<!-- /Invoice Information -->
							
						</div>	
					</div>
				</div>
			</div>
		</div>
		<!-- /View Invoice -->			

		 <!--View Report -->
		 <div class="modal fade custom-modals" id="view_report">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h3 class="modal-title">View Report</h3>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="fa-solid fa-xmark"></i>
						</button>
					</div>				
					<div class="modal-body pb-0">
						<div class="prescribe-download gap-2">
							<h5>21 Mar  2024</h5>
							<ul>
								<li><a href="javascript:void(0);" class="print-link"><i class="fa-solid fa-print"></i></a></li>
								<li><a href="#" class="btn btn-md btn-primary-gradient rounded-pill">Download</a></li>
							</ul>							
						</div>
						<div class="view-prescribe-details p-0 border-0">
							
							<!-- Invoice Item -->
							<div class="invoice-item">
								<div class="row">
									<div class="col-md-6">
										<div class="invoice-info d-flex align-items-center">
											<div class="clinic-image d-inline-flex align-items-center justify-content-center">
												<img src="{{ asset('backend/assets/img/icons/vtaplus.svg') }}" alt="img">
											</div>
											<div>
												<h6 class="fs-16 fw-semibold">Vitalplus Clinic</h6>
												<p class="fs-14 fw-medium">Dr. Sandy Maria</p>
												<p class="fs-14">MBLS,MS</p>
											</div>
										</div>
									</div>
									<div class="col-md-6">
										<div class="invoice-info2">
											<p><span>Test Type : </span>CBC</p>
											<p><span>Collected On : </span>20 Mar 2024, 10:00 AM</p>
											<p><span>Reported On :  </span>21 Mar 2024, 11:00 AM</p>
										</div>
									</div>
									<div class="col-md-12">
										<div class="patient-infos d-flex align-items-center justify-content-between gap-3 flex-wrap">
											<div class="d-flex align-items-center">
												<span class="avatar me-2">
													<img src="{{ asset('backend/assets/img/doctors-dashboard/profile-06.jpg') }}" class="rounded" alt="img">
												</span>
												<div>
													<h6 class="fs-14 fw-medium">Hendrita Kearns</h6>
													<p>Patient ID : PT254654</p>
												</div>
											</div>
											<div>
												<h6 class="fs-14 fw-medium">Gender</h6>
												<p>Female</p>
											</div>
											<div>
												<h6 class="fs-14 fw-medium">Age</h6>
												<p>32 years </p>
											</div>
											<div>
												<h6 class="fs-14 fw-medium">Blood</h6>
												<p>O+</p>
											</div>
											<div>
												<h6 class="fs-14 fw-medium">Type</h6>
												<p>Outpatient</p>
											</div>
										</div>
									</div>
								</div>
							</div>
							<!-- /Invoice Item -->
							
							<div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-3">
								<h6>Complete Blood Count(CBC)</h6>
								<p class="fs-14 mb-0"><span class="text-gray-9">Primary Test Type :</span> Blood</p>
							</div>

							<!-- Invoice Item -->
							<div class="invoice-item invoice-table-wrap">
								<div class="row">
									<div class="col-md-12">
										<div class="table-responsive inv-table">
											<table class="invoice-table table table-bordered">
												<thead>
													<tr>
														<th>Investigation</th>
														<th>Result</th>
														<th>Reference Value</th>
														<th>Unit</th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td class="report-title" colspan="4">HEMOGLOBIN</td>
													</tr>
													<tr>
														<td>Hemoglobin (Hb)</td>
														<td>12.5<span class="badge badge-info-transparent text-xs d-inline-block rounded-pill ms-1">Low</span></td>
														<td>13.0 - 17.0</td>
														<td>g/dL</td>
													</tr>
													<tr>
														<td class="report-title" colspan="4">RBC COUNT</td>
													</tr>
													<tr>
														<td>Total RBC Count</td>
														<td>5.2</td>
														<td>4.5 - 5.5</td>
														<td>million cells/µL</td>
													</tr>
													<tr>
														<td class="report-title" colspan="4">BLOOD INDICES</td>
													</tr>
													<tr>
														<td>Packed Cell Volume (PCV)</td>
														<td class="text-danger">57.5<span class="badge badge-danger-transparent text-xs d-inline-block rounded-pill ms-1">High</span></td>
														<td>40 - 50</td>
														<td>%</td>
													</tr>
													<tr>
														<td>Mean Corpuscular Volume (MCV) <span class="fs-10 text-gray-6">Calculated</span></td>
														<td>87.75</td>
														<td>83 - 101</td>
														<td>fL</td>
													</tr>
													<tr>
														<td>MCH Calculated</td>
														<td>27.72</td>
														<td>27 - 32</td>
														<td>pg</td>
													</tr>
													<tr>
														<td>MCHC Calculated</td>
														<td>32.8</td>
														<td>32.5 - 34.5</td>
														<td>g/dL</td>
													</tr>
													<tr>
														<td>RDW</td>
														<td>13.6</td>
														<td>11.6 - 14.0</td>
														<td>%</td>
													</tr>
													<tr>
														<td class="report-title" colspan="4">WBC COUNT</td>
													</tr>
													<tr>
														<td>Total WBC Count</td>
														<td>9000</td>
														<td>4000 - 11000</td>
														<td>cells/µL</td>
													</tr>
													<tr>
														<td class="report-title" colspan="4">DIFFERENTIAL WBC COUNT</td>
													</tr>
													<tr>
														<td>Neutrophils</td>
														<td>60</td>
														<td>50 - 62</td>
														<td>%</td>
													</tr>
													<tr>
														<td>Lymphocytes</td>
														<td>31</td>
														<td>20 - 40</td>
														<td>%</td>
													</tr>
													<tr>
														<td>Eosinophils</td>
														<td>01</td>
														<td>00 - 06</td>
														<td>%</td>
													</tr>
													<tr>
														<td>Monocytes</td>
														<td>07</td>
														<td>00 - 10</td>
														<td>%</td>
													</tr>
													<tr>
														<td>Basophils</td>
														<td>01</td>
														<td>00 - 02</td>
														<td>%</td>
													</tr>
													<tr>
														<td>Platelet Count</td>
														<td>248157</td>
														<td>150000 - 410000</td>
														<td>µL</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<!-- /Invoice Item -->

							<p class="mb-2"><span class="text-gray-9 fw-medium">Instruments :</span> Fully Automated Cell Counter - Mindray 300</p>
							<p class="mb-3"><span class="text-gray-9 fw-medium">Interpretation :</span> Further confirm for Anemia</p>

							<div class="row align-items-center">
								<div class="col-md-6">
									<div class="scan-wrap">
										<h6>Scan to download report</h6>
										<img src="{{ asset('backend/assets/img/scan.png') }}" alt="scan">
									</div>
								</div>
								<div class="col-md-6">
									<div class="prescriber-info">
										<h6>Dr. Edalin Hendry</h6>
										<p>Dept of Cardiology</p>
									</div>
								</div>
							</div>

							<ul class="nav inv-paginate justify-content-center">
								<li>Page 01 of <a href="#" data-bs-toggle="modal" data-bs-target="#view_prescription2" data-bs-dismiss="modal">02</a></li>
							</ul>
						</div>	
					</div>
				</div>
			</div>
		</div>
		<!-- /View Report -->

		<!--View Prescription -->
		<div class="modal fade custom-modals" id="view_prescription">
			<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h3 class="modal-title">View Prescription</h3>
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
							<i class="fa-solid fa-xmark"></i>
						</button>
					</div>				
					<div class="modal-body pb-0">
						<div class="prescribe-download">
							<h5>21 Mar  2024</h5>
							<ul>
								<li><a href="javascript:void(0);" class="print-link"><i class="isax isax-printer"></i></a></li>
								<li><a href="#" class="btn btn-primary-gradient rounded-pill">Download</a></li>
							</ul>							
						</div>
						<div class="view-prescribe invoice-content mb-0">
							<div class="invoice-item">
								<div class="row">
									<div class="col-md-6">
										<div class="invoice-logo">
											<img src="{{ asset('backend/assets/img/logo.svg') }}" alt="logo">
										</div>
									</div>
									<div class="col-md-6">
										<p class="invoice-details">
											<strong>Prescription ID :</strong> #PR-123 <br>
											<strong>Issued:</strong> 21 Mar 2024
										</p>
									</div>
								</div>
							</div>
							
							<!-- Invoice Item -->
							<div class="invoice-item">
								<div class="row">
									<div class="col-md-6">
										<div class="invoice-info">
											<h6 class="customer-text">Doctor Details</h6>
											<p class="invoice-details invoice-details-two">
												Edalin Hendry <br>
												806 Twin Willow Lane, <br>
												Newyork, USA <br>
											</p>
										</div>
									</div>
									<div class="col-md-6">
										<div class="invoice-info invoice-info2">
											<h6 class="customer-text">Patient Details</h6>
											<p class="invoice-details">
												Adrian Marshall <br>
												299 Star Trek Drive,<br>
												Florida, 32405, USA <br>
											</p>
										</div>
									</div>
								</div>
							</div>
							<!-- /Invoice Item -->
							
							<!-- Invoice Item -->
							<div class="invoice-item invoice-table-wrap">
								<div class="row">
									<div class="col-md-12">
										<h6>Prescription  Details</h6>
										<div class="table-responsive">
											<table class="invoice-table table table-bordered">
												<thead>
													<tr>
														<th>Medicine Name</th>
														<th>Dosage</th>
														<th>Frequency</th>
														<th>Duration</th>
														<th>Timings</th>
													</tr>
												</thead>
												<tbody>
													<tr>
														<td>Ecosprin 75MG [Asprin 75 MG Oral Tab]</td>
														<td>75 mg <span>Oral Tab</span></td>
														<td>1-0-0-1</td>
														<td>1 month</td>
														<td>Before Meal</td>
													</tr>
													<tr>
														<td>Alexer 90MG Tab</td>
														<td>90 mg <span>Oral Tab</span></td>
														<td>1-0-0-1</td>
														<td>1 month</td>
														<td>Before Meal</td>
													</tr>
													<tr>
														<td>Ramistar XL2.5</td>
														<td>60 mg <span>Oral Tab</span></td>
														<td>1-0-0-0</td>
														<td>1 month</td>
														<td>After Meal</td>
													</tr>
													<tr>
														<td>Metscore</td>
														<td>90 mg <span>Oral Tab</span></td>
														<td>1-0-0-1</td>
														<td>1 month</td>
														<td>After Meal</td>
													</tr>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<!-- /Invoice Item -->
							
							<!-- Invoice Information -->
							<div class="other-info">
								<h4>Other information</h4>
								<p class="mb-0">An account of the present illness, which includes the circumstances surrounding the onset of recent health changes and the chronology of subsequent events that have led the patient to seek medicine</p>
							</div>
							<div class="other-info">
								<h4>Follow Up</h4>
								<p class="mb-0">Follow up after 3 months, Have to come on empty stomach</p>
							</div>
							<div class="prescriber-info">
								<h6>Dr. Edalin Hendry</h6>
								<p>Dept of Cardiology</p>
							</div>
							<!-- /Invoice Information -->
							
						</div>	
					</div>
				</div>
			</div>
		</div>
		<!-- /View Prescription -->

		<!-- Delete -->
		<div class="modal fade custom-modals" id="delete_modal">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-body p-4 text-center">
						<form action="patient-dashboard.html">
							<span class="del-icon mb-2 mx-auto">
								<i class="isax isax-trash"></i>
							</span>
							<h3 class="mb-2">Delete Record</h3>
							<p class="mb-3">Are you sure you want to delete this record?</p>
							<div class="d-flex justify-content-center flex-wrap gap-3">
								<a href="#" class="btn btn-md btn-dark rounded-pill" data-bs-dismiss="modal">Cancel</a>
								<button type="submit" class="btn btn-md btn-primary-gradient rounded-pill">Yes Delete</button>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
		<!-- /Delete -->
@endsection
