@extends('doctor.body.docotor_master')
@section('doctor')
    <div class="dashboard-header">
        <h3>Appointments</h3>
    </div>
    @include('doctor.dashboard.appointments.flash')
    <div class="d-flex flex-wrap gap-2 mb-3">
        <a href="{{ route('doctor.appointments') }}" @class(['btn btn-sm', 'btn-primary' => ! $status, 'btn-light border' => $status])>All</a>
        @foreach (\App\Enums\BookingStatus::cases() as $case)
            <a href="{{ route('doctor.appointments', ['status' => strtolower($case->name)]) }}" @class(['btn btn-sm', 'btn-primary' => $status === $case, 'btn-light border' => $status !== $case])>{{ $case->label() }}</a>
        @endforeach
    </div>
    <div class="card">
        <div class="card-body">
            @include('doctor.dashboard.appointments.table')
        </div>
    </div>
    {{ $bookings->links('pagination::bootstrap-5') }}
@endsection
