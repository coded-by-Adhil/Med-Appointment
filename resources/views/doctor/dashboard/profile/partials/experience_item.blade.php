{{--
    One experience entry (accordion item) on Profile Settings > Experience.
    $key      array key used in the field names (experiences[$key][...]); "__KEY__" in the "Add New" template
    $row      field values: saved values, or what was typed before a failed save
    $saved    the saved DoctorExperience for this row, or null for a new one
    $open     whether the item starts expanded
--}}
@php

    $row = is_array($row ?? null) ? $row : [];
    $field = fn (string $name) => "experiences[{$key}][{$name}]";
    $errorKey = fn (string $name) => "experiences.{$key}.{$name}";
    $parseDate = function ($value) {
        try {
            return is_string($value) && $value !== '' ? \Illuminate\Support\Carbon::createFromFormat('!d/m/Y', $value) : null;
        } catch (\Throwable) {
            return null;
        }
    };

    $isCurrent = ! empty($row['is_current']);
    $start = $parseDate($row['start_date'] ?? null);
    $end = $isCurrent ? null : $parseDate($row['end_date'] ?? null);
    $duration = $start && ($isCurrent || $end) ? \App\Models\DoctorExperience::formatDuration($start, $end) : '';

    $hospital = trim((string) ($row['hospital'] ?? ''));
    $label = $hospital === ''
        ? (empty($row['id']) ? 'New Experience' : 'Experience')
        : $hospital.(trim((string) ($row['location'] ?? '')) !== '' ? ', '.trim($row['location']) : '')
            .($start ? ' ('.$start->format('d M Y').' - '.($isCurrent ? 'Present' : ($end ? $end->format('d M Y') : '')).')' : '');

    $logoUrl = $saved?->logoUrl();
    $employmentType = (int) ($row['employment_type'] ?? \App\Enums\EmploymentType::FullTime->value);
@endphp

<div class="user-accordion-item js-experience-item">
    <a href="#" class="accordion-wrap {{ $open ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#experience-{{ $key }}">{{ $label }}<span class="js-delete-experience">Delete</span></a>
    <div class="accordion-collapse collapse {{ $open ? 'show' : '' }}" id="experience-{{ $key }}" data-bs-parent="#list-accord">
        <div class="content-collapse">
            <div class="add-service-info">
                <div class="add-info">
                    @if (! empty($row['id']))
                        <input type="hidden" name="{{ $field('id') }}" value="{{ $row['id'] }}">
                    @endif
                    @error($errorKey('id'))
                        <div class="alert alert-danger py-2">{{ $message }}</div>
                    @enderror
                    <div class="row align-items-center">
                        <div class="col-md-12">
                            <div class="form-wrap mb-2">
                                <div class="change-avatar img-upload">
                                    <div class="profile-img js-logo-preview">
                                        @if ($logoUrl && empty($row['remove_logo']))
                                            <img src="{{ $logoUrl }}" alt="Hospital logo">
                                        @else
                                            <i class="fa-solid fa-file-image"></i>
                                        @endif
                                    </div>
                                    <div class="upload-img">
                                        <h5>Hospital Logo</h5>
                                        <div class="imgs-load d-flex align-items-center">
                                            <div class="change-photo">
                                                Upload New
                                                <input type="file" name="{{ $field('logo') }}" class="upload js-logo-input" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                            </div>
                                            <a href="#" class="upload-remove js-logo-remove">Remove</a>
                                            <input type="hidden" name="{{ $field('remove_logo') }}" value="{{ empty($row['remove_logo']) ? 0 : 1 }}" class="js-remove-logo-flag">
                                        </div>
                                        <p class="form-text">Your Image should Below 4 MB, Accepted format jpg, png, webp</p>
                                        @error($errorKey('logo'))
                                            <div class="text-danger small">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Title</label>
                                <input type="text" name="{{ $field('title') }}" maxlength="150" value="{{ $row['title'] ?? '' }}"
                                    class="form-control @error($errorKey('title')) is-invalid @enderror">
                                @error($errorKey('title'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Hospital <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('hospital') }}" maxlength="150" value="{{ $row['hospital'] ?? '' }}"
                                    class="form-control @error($errorKey('hospital')) is-invalid @enderror">
                                @error($errorKey('hospital'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Year of Experience</label>
                                <input type="text" class="form-control js-duration" value="{{ $duration }}" readonly tabindex="-1"
                                    placeholder="Worked out from the dates">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Location <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('location') }}" maxlength="150" value="{{ $row['location'] ?? '' }}"
                                    class="form-control @error($errorKey('location')) is-invalid @enderror">
                                @error($errorKey('location'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Employement </label>
                                <select class="select" name="{{ $field('employment_type') }}">
                                    @foreach (\App\Enums\EmploymentType::cases() as $type)
                                        <option value="{{ $type->value }}" @selected($employmentType === $type->value)>{{ $type->label() }}</option>
                                    @endforeach
                                </select>
                                @error($errorKey('employment_type'))
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-wrap">
                                <label class="col-form-label">Job Description <span class="text-danger">*</span></label>
                                <textarea name="{{ $field('job_description') }}" maxlength="2000" rows="3"
                                    class="form-control @error($errorKey('job_description')) is-invalid @enderror">{{ $row['job_description'] ?? '' }}</textarea>
                                @error($errorKey('job_description'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Start Date <span class="text-danger">*</span></label>
                                <div class="form-icon">
                                    <input type="text" name="{{ $field('start_date') }}" value="{{ $row['start_date'] ?? '' }}" placeholder="DD/MM/YYYY" autocomplete="off"
                                        class="form-control datetimepicker js-start-date @error($errorKey('start_date')) is-invalid @enderror">
                                    <span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
                                </div>
                                @error($errorKey('start_date'))
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">End Date <span class="text-danger">*</span></label>
                                <div class="form-icon">
                                    <input type="text" name="{{ $field('end_date') }}" value="{{ $isCurrent ? '' : ($row['end_date'] ?? '') }}" placeholder="DD/MM/YYYY" autocomplete="off"
                                        class="form-control datetimepicker js-end-date @error($errorKey('end_date')) is-invalid @enderror" @disabled($isCurrent)>
                                    <span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
                                </div>
                                @error($errorKey('end_date'))
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">&nbsp;</label>
                                <div class="form-check">
                                    <label class="form-check-label">
                                        <input class="form-check-input js-current" type="checkbox" name="{{ $field('is_current') }}" value="1" @checked($isCurrent)> I Currently Working Here
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <a href="#" class="reset more-item js-reset-experience">Reset</a>
                </div>
            </div>
        </div>
    </div>
</div>
