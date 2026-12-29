<form method="POST" action="{{ route('doctor.booking.store', [$doctor->id, 4]) }}" enctype="multipart/form-data">
    @csrf
    <div class="card booking-card mb-0">
        <div class="card-header"><div class="booking-header pb-0">@include('frontend.booking.doctor')</div></div>
        <div class="card-body booking-body">
            <div class="card mb-0">
                <div class="card-body pb-1">
                    <div class="row">
                        @foreach ([
                            'first_name' => ['First Name', 'text', 100],
                            'last_name' => ['Last Name', 'text', 100],
                            'phone' => ['Phone Number', 'tel', 20],
                            'email' => ['Email Address', 'email', 255],
                        ] as $name => [$label, $type, $max])
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label class="form-label" for="{{ $name }}">{{ $label }}{!! $name === 'last_name' ? '' : ' <span class="text-danger">*</span>' !!}</label>
                                    <input type="{{ $type }}" class="form-control" name="{{ $name }}" id="{{ $name }}" maxlength="{{ $max }}" value="{{ old($name, $data[4][$name] ?? $patient->$name) }}">
                                </div>
                            </div>
                        @endforeach
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="symptoms">Symptoms</label>
                                <input type="text" class="form-control" name="symptoms" id="symptoms" maxlength="255" value="{{ old('symptoms', $data[4]['symptoms'] ?? '') }}">
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="mb-3">
                                <label class="form-label" for="attachment">Attachment (JPG, PNG or PDF, up to 4 MB)</label>
                                <input type="file" class="form-control" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.pdf">
                                @if (! empty($data[4]['attachment']))
                                    <small class="text-success">A file is already attached. Choose another to replace it.</small>
                                @endif
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="mb-3">
                                <label class="form-label" for="reason">Reason for Visit <span class="text-danger">*</span></label>
                                <textarea class="form-control" name="reason" id="reason" rows="3" maxlength="1000">{{ old('reason', $data[4]['reason'] ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @include('frontend.booking.footer', ['next' => 'Select Payment'])
    </div>
</form>
