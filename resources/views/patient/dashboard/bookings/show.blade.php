@extends('patient.body.patient_master')
@section('patient')
    <div class="dashboard-header d-print-none">
        <h3>Invoice</h3>
        <button type="button" class="btn btn-primary rounded-pill" onclick="window.print()">Print Invoice</button>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="d-flex justify-content-between flex-wrap mb-4">
                <img src="{{ asset('backend/assets/img/logo.svg') }}" alt="Logo" style="height: 40px; width: auto;">
                <div class="text-end">
                    <h5 class="mb-1">Invoice {{ $booking->invoiceNumber() }}</h5>
                    <p class="mb-0">Issued: {{ $booking->payment->paid_at->timezone(config('booking.timezone'))->format('j M Y') }}</p>
                </div>
            </div>
            <div class="row mb-3">
                <div class="col-sm-6">
                    <h6>Invoice From</h6>
                    <p>{{ $booking->doctor->display_name ?: 'Dr. '.$booking->doctor->name }}<br>{{ $booking->clinic_address }}</p>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <h6>Invoice To</h6>
                    <p>{{ $booking->patientName() }}<br>{{ $booking->email }}<br>{{ $booking->phone }}</p>
                </div>
            </div>
            @include('booking.details')
            <div class="table-responsive">
                <table class="table table-center">
                    <thead><tr><th>Service</th><th class="text-end">Price</th></tr></thead>
                    <tbody>
                        @foreach ($booking->services as $service)
                            <tr><td>{{ $service['name'] }}</td><td class="text-end">${{ number_format((float) $service['price'], 2) }}</td></tr>
                        @endforeach
                        <tr><th>Total</th><th class="text-end">${{ number_format((float) $booking->total_amount, 2) }}</th></tr>
                    </tbody>
                </table>
            </div>
            <p class="mb-0">
                {{ $booking->payment->statusLabel() }} by {{ $booking->payment->card_brand }} card ending {{ $booking->payment->card_last4 }}.
                Transaction: {{ $booking->payment->transaction_id }}
            </p>
            @if ($booking->attachment)
                <p class="mt-2 mb-0 d-print-none"><a href="{{ route('bookings.attachment', $booking) }}">Download your attachment</a></p>
            @endif
        </div>
    </div>
@endsection
