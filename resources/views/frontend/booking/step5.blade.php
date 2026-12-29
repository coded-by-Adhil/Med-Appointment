<form method="POST" action="{{ route('doctor.booking.store', [$doctor->id, 5]) }}" id="pay-form">
    @csrf
    <input type="hidden" name="amount" value="{{ $summary['total'] }}">
    <div class="card booking-card mb-0">
        <div class="card-header"><div class="booking-header pb-0">@include('frontend.booking.doctor')</div></div>
        <div class="card-body booking-body">
            <div class="row">
                <div class="col-lg-6 d-flex">
                    <div class="card flex-fill mb-3 mb-lg-0">
                        <div class="card-body">
                            <h6 class="mb-3"><img src="{{ asset('backend/assets/img/icons/payment-icon-05.svg') }}" class="me-2" alt="">Credit Card</h6>
                            <div class="alert alert-info fs-14">Test mode: no money is charged. Use card 4242 4242 4242 4242, any future date and any CVV.</div>
                            <div class="mb-3">
                                <label class="form-label" for="card_holder">Card Holder Name</label>
                                <input type="text" class="form-control" name="card_holder" id="card_holder" maxlength="100" autocomplete="cc-name" value="{{ old('card_holder') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="card_number">Card Number</label>
                                <input type="text" class="form-control" name="card_number" id="card_number" maxlength="23" inputmode="numeric" autocomplete="cc-number">
                            </div>
                            <div class="row">
                                <div class="col-6">
                                    <label class="form-label" for="expiry">Expiry (MM/YY)</label>
                                    <input type="text" class="form-control" name="expiry" id="expiry" maxlength="5" placeholder="MM/YY" autocomplete="cc-exp">
                                </div>
                                <div class="col-6">
                                    <label class="form-label" for="cvv">CVV</label>
                                    <input type="password" class="form-control" name="cvv" id="cvv" maxlength="4" inputmode="numeric" autocomplete="cc-csc">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 d-flex">
                    <div class="card flex-fill mb-0">
                        <div class="card-body">
                            <h6 class="mb-3">Payment Info</h6>
                            @foreach ($summary['services'] as $service)
                                <div class="d-flex justify-content-between mb-2">
                                    <p class="mb-0">{{ $service['name'] }}</p>
                                    <span class="fw-medium">{{ $money($service['price']) }}</span>
                                </div>
                            @endforeach
                            <div class="bg-primary d-flex justify-content-between p-3 rounded mt-3">
                                <h6 class="text-white mb-0">Total</h6>
                                <h6 class="text-white mb-0">{{ $money($summary['total']) }}</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('frontend.booking.footer', ['next' => 'Confirm & Pay'])
    </div>
</form>

@push('scripts')
<script>
    // Stop a second click from sending the payment twice.
    $('#pay-form').on('submit', function () {
        $(this).find('button[type="submit"]').prop('disabled', true);
    });
</script>
@endpush
