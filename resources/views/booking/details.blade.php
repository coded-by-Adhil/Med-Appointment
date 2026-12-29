<div class="row">
    <div class="col-md-6 mb-3">
        <label class="form-label">Booking Number</label>
        <div class="form-plain-text">{{ $booking->number }}</div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Status</label>
        <div><span class="badge {{ $booking->status->badge() }}">{{ $booking->status->label() }}</span></div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Date & Time</label>
        <div class="form-plain-text">{{ $booking->whenLabel() }}</div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Appointment type</label>
        <div class="form-plain-text">{{ $booking->appointment_type->label() }}</div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Speciality</label>
        <div class="form-plain-text">{{ $booking->speciality_name }}</div>
    </div>
    <div class="col-md-6 mb-3">
        <label class="form-label">Services</label>
        <div class="form-plain-text">{{ implode(', ', array_column($booking->services, 'name')) }}</div>
    </div>
    @if ($booking->clinic_name)
        <div class="col-md-12 mb-3">
            <label class="form-label">Clinic</label>
            <div class="form-plain-text">{{ $booking->clinic_name }}, {{ $booking->clinic_address }}</div>
        </div>
    @endif
</div>
