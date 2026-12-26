@extends('doctor.body.docotor_master')
@section('doctor')

@php
    // Saved hours by day (1 = Monday ... 7 = Sunday). Before the first save, Monday to
    // Friday are suggested as open from 09:00 AM to 05:00 PM.
    $savedByDay = $doctor->businessHours->keyBy(fn ($hour) => $hour->day_of_week->value);
    $hasSaved = $savedByDay->isNotEmpty();

    $days = [];
    foreach (\App\Enums\WeekDay::cases() as $day) {
        $saved = $savedByDay->get($day->value);
        $suggestOpen = ! $hasSaved && $day->isWorkingDayByDefault();

        $isOpen = (bool) old("hours.{$day->value}.is_open", $saved ? $saved->is_open : $suggestOpen);
        $start = old("hours.{$day->value}.start_time",
            $saved ? \App\Models\DoctorBusinessHour::displayTime($saved->start_time) : ($suggestOpen ? '09:00 AM' : ''));
        $end = old("hours.{$day->value}.end_time",
            $saved ? \App\Models\DoctorBusinessHour::displayTime($saved->end_time) : ($suggestOpen ? '05:00 PM' : ''));

        $days[] = [
            'day' => $day,
            'key' => $day->value,
            'slug' => strtolower($day->name),
            'open' => $isOpen,
            'start' => (string) $start,
            'end' => (string) $end,
            'hasError' => $errors->has("hours.{$day->value}.*"),
        ];
    }

    // Expand the first day with an error, otherwise the first open day (or Monday).
    $expanded = collect($days)->firstWhere('hasError', true)
        ?? collect($days)->firstWhere('open', true)
        ?? $days[0];
@endphp

<!-- Profile Settings -->
<div class="dashboard-header">
    <h3>Profile Settings</h3>
</div>

<!-- Settings List -->
<div class="setting-tab">
    <div class="appointment-tabs">
        <ul class="nav">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.profile') }}">Basic Details</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.experience') }}">Experience</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.education') }}">Education</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('doctor.clinics') }}">Clinics</a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('doctor.hours') }}">Business Hours</a>
            </li>
        </ul>
    </div>
</div>
<!-- /Settings List -->

@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        Please fix the highlighted times below.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@elseif (! $hasSaved)
    <div class="alert alert-info" role="alert">
        You have not saved your business hours yet. Monday to Friday, 09:00 AM to 05:00 PM, is filled in as a suggestion:
        change it as you need and click "Save Changes".
    </div>
@endif

<div class="dashboard-header border-0 mb-0">
    <h3>Business Hours</h3>
</div>

<form action="{{ route('doctor.hours.update') }}" method="POST" id="doctorHoursForm">
    @csrf

    <div class="business-wrap">
        <h4>Select Business days</h4>
        <p class="text-muted small mb-2">Click a day to open or close it. Patients can only book on open days.</p>
        <ul class="business-nav">
            @foreach ($days as $d)
                <li>
                    <a href="#" role="button" class="js-day-toggle {{ $d['open'] ? 'active' : '' }}" data-day="{{ $d['key'] }}"
                        aria-pressed="{{ $d['open'] ? 'true' : 'false' }}">{{ $d['day']->label() }}</a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="accordions business-info" id="list-accord">
        @foreach ($days as $d)
            @php
                $field = fn (string $name) => "hours[{$d['key']}][{$name}]";
                $errorKey = fn (string $name) => "hours.{$d['key']}.{$name}";
                $isExpanded = $d['key'] === $expanded['key'];
            @endphp

            <!-- Business Hours -->
            <div class="user-accordion-item tab-items js-day {{ $d['open'] ? 'active' : '' }}" id="day-{{ $d['slug'] }}" data-day="{{ $d['key'] }}">
                <input type="hidden" name="{{ $field('is_open') }}" value="{{ $d['open'] ? 1 : 0 }}" class="js-is-open">
                <a href="#" class="accordion-wrap {{ $isExpanded ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#{{ $d['slug'] }}">
                    <div>
                        {{ $d['day']->label() }}
                        <small class="js-day-summary fw-normal ms-2 {{ $d['open'] ? 'text-muted' : 'text-danger' }}">{{ $d['open'] ? trim($d['start'].' - '.$d['end'], ' -') : 'Closed' }}</small>
                    </div>
                    <span class="edit">Edit</span>
                </a>
                <div class="accordion-collapse collapse {{ $isExpanded ? 'show' : '' }}" id="{{ $d['slug'] }}" data-bs-parent="#list-accord">
                    <div class="content-collapse pb-0">
                        <p class="text-muted small js-closed-note {{ $d['open'] ? 'd-none' : '' }}">
                            Closed. Click "{{ $d['day']->label() }}" above to open this day.
                        </p>
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <div class="form-wrap">
                                    <label class="col-form-label">From <span class="text-danger">*</span></label>
                                    <div class="form-icon">
                                        <input type="text" name="{{ $field('start_time') }}" value="{{ $d['start'] }}" placeholder="09:00 AM" autocomplete="off"
                                            class="form-control js-time js-start @error($errorKey('start_time')) is-invalid @enderror" @disabled(! $d['open'])>
                                        <span class="icon"><i class="fa-solid fa-clock"></i></span>
                                    </div>
                                    @error($errorKey('start_time'))
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-wrap">
                                    <label class="col-form-label">To <span class="text-danger">*</span></label>
                                    <div class="form-icon">
                                        <input type="text" name="{{ $field('end_time') }}" value="{{ $d['end'] }}" placeholder="05:00 PM" autocomplete="off"
                                            class="form-control js-time js-end @error($errorKey('end_time')) is-invalid @enderror" @disabled(! $d['open'])>
                                        <span class="icon"><i class="fa-solid fa-clock"></i></span>
                                    </div>
                                    @error($errorKey('end_time'))
                                        <div class="text-danger small">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        <div class="text-end mb-3 js-copy-wrap {{ $d['open'] ? '' : 'd-none' }}">
                            <a href="#" class="more-item js-copy-hours">Copy these hours to all open days</a>
                        </div>
                    </div>
                </div>
            </div>
            <!-- /Business Hours -->
        @endforeach
    </div>

    <div class="modal-btn text-end">
        <a href="{{ route('doctor.dashboard') }}" class="btn btn-gray">Cancel</a>
        <button type="submit" class="btn btn-primary prime-btn">Save Changes</button>
    </div>

</form>
<!-- /Profile Settings -->

@endsection

@push('scripts')
<script>
    $(function () {
        // 12-hour times like "09:30 AM" (the same format the server expects).
        $('.js-time').datetimepicker({
            format: 'hh:mm A',
            stepping: 5,
            useCurrent: false,
            icons: { up: 'fas fa-angle-up', down: 'fas fa-angle-down', next: 'fas fa-angle-right', previous: 'fas fa-angle-left' }
        });

        function dayItem(day) {
            return $('.js-day[data-day="' + day + '"]');
        }

        // The grey text next to the day name: its hours, or "Closed".
        function updateSummary(item) {
            var open = item.find('.js-is-open').val() === '1';
            var start = $.trim(item.find('.js-start').val());
            var end = $.trim(item.find('.js-end').val());
            var text = open ? [start, end].filter(Boolean).join(' - ') : 'Closed';
            item.find('.js-day-summary').text(text).toggleClass('text-muted', open).toggleClass('text-danger', !open);
        }

        function setOpen(item, open) {
            item.find('.js-is-open').val(open ? '1' : '0');
            item.toggleClass('active', open);
            item.find('.js-time').prop('disabled', !open);
            item.find('.js-closed-note').toggleClass('d-none', open);
            item.find('.js-copy-wrap').toggleClass('d-none', !open);
            $('.js-day-toggle[data-day="' + item.data('day') + '"]').toggleClass('active', open).attr('aria-pressed', open ? 'true' : 'false');
            updateSummary(item);
        }

        // Clicking a day opens or closes it; an opened day is expanded so its times can be set.
        $('.js-day-toggle').on('click', function (e) {
            e.preventDefault();
            var item = dayItem($(this).data('day'));
            var open = item.find('.js-is-open').val() !== '1';
            setOpen(item, open);
            if (open) {
                bootstrap.Collapse.getOrCreateInstance(item.find('.accordion-collapse')[0]).show();
            }
        });

        $('.js-time').on('dp.change change keyup', function () {
            updateSummary($(this).closest('.js-day'));
        });

        // Give every open day the same hours as this one.
        $('.js-copy-hours').on('click', function (e) {
            e.preventDefault();
            var source = $(this).closest('.js-day');
            var start = source.find('.js-start').val();
            var end = source.find('.js-end').val();
            $('.js-day').each(function () {
                var item = $(this);
                if (item.find('.js-is-open').val() === '1') {
                    item.find('.js-start').val(start);
                    item.find('.js-end').val(end);
                    updateSummary(item);
                }
            });
        });
    });
</script>
@endpush
