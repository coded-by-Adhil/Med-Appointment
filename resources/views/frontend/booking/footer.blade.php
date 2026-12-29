<div class="card-footer">
    <div class="d-flex align-items-center flex-wrap row-gap-2 justify-content-between">
        <a href="{{ $step === 1 ? route('doctor.details', $doctor->id) : route('doctor.booking', [$doctor->id, $step - 1]) }}" class="btn btn-md btn-dark d-inline-flex align-items-center rounded-pill">
            <i class="isax isax-arrow-left-2 me-1"></i>Back
        </a>
        <button type="submit" class="btn btn-md btn-primary-gradient d-inline-flex align-items-center rounded-pill" @disabled($disabled ?? false)>
            {{ $next }}<i class="isax isax-arrow-right-3 ms-1"></i>
        </button>
    </div>
</div>
