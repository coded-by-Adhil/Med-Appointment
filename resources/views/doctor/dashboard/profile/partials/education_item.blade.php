{{--
    One education entry (accordion item) on Profile Settings > Education.
    $key      array key used in the field names (educations[$key][...]); "__KEY__" in the "Add New" template
    $row      field values: saved values, or what was typed before a failed save
    $saved    the saved DoctorEducation for this row, or null for a new one
    $open     whether the item starts expanded
--}}
@php
    $row = is_array($row ?? null) ? $row : [];
    $field = fn (string $name) => "educations[{$key}][{$name}]";
    $errorKey = fn (string $name) => "educations.{$key}.{$name}";
    $parseDate = function ($value) {
        try {
            return is_string($value) && $value !== '' ? \Illuminate\Support\Carbon::createFromFormat('!d/m/Y', $value) : null;
        } catch (\Throwable) {
            return null;
        }
    };

    $start = $parseDate($row['start_date'] ?? null);
    $end = $parseDate($row['end_date'] ?? null);
    $duration = $start && $end && ! $end->lt($start) ? \App\Models\DoctorEducation::formatDuration($start, $end) : '';

    $course = trim((string) ($row['course'] ?? ''));
    $institution = trim((string) ($row['institution'] ?? ''));
    $label = $course === '' && $institution === ''
        ? (empty($row['id']) ? 'New Education' : 'Education')
        : implode(', ', array_filter([$course, $institution]))
            .($start ? ' ('.$start->format('M Y').' - '.($end ? $end->format('M Y') : '').')' : '');

    $logoUrl = $saved?->logoUrl();
@endphp

<div class="user-accordion-item js-education-item">
    <a href="#" class="accordion-wrap {{ $open ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#education-{{ $key }}">{{ $label }}<span class="js-delete-education">Delete</span></a>
    <div class="accordion-collapse collapse {{ $open ? 'show' : '' }}" id="education-{{ $key }}" data-bs-parent="#list-accord">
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
                                            <img src="{{ $logoUrl }}" alt="Institution logo">
                                        @else
                                            <i class="fa-solid fa-file-image"></i>
                                        @endif
                                    </div>
                                    <div class="upload-img">
                                        <h5>Logo</h5>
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
                        <div class="col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Name of the institution <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('institution') }}" maxlength="150" value="{{ $row['institution'] ?? '' }}"
                                    class="form-control @error($errorKey('institution')) is-invalid @enderror">
                                @error($errorKey('institution'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Course <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('course') }}" maxlength="150" value="{{ $row['course'] ?? '' }}" placeholder="e.g. MBBS, MD General Medicine"
                                    class="form-control @error($errorKey('course')) is-invalid @enderror">
                                @error($errorKey('course'))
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
                                    <input type="text" name="{{ $field('end_date') }}" value="{{ $row['end_date'] ?? '' }}" placeholder="DD/MM/YYYY" autocomplete="off"
                                        class="form-control datetimepicker js-end-date @error($errorKey('end_date')) is-invalid @enderror">
                                    <span class="icon"><i class="fa-regular fa-calendar-days"></i></span>
                                </div>
                                @error($errorKey('end_date'))
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-lg-4 col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">No of Years</label>
                                <input type="text" class="form-control js-duration" value="{{ $duration }}" readonly tabindex="-1"
                                    placeholder="Worked out from the dates">
                            </div>
                        </div>
                        <div class="col-lg-12">
                            <div class="form-wrap">
                                <label class="col-form-label">Description <span class="text-danger">*</span></label>
                                <textarea name="{{ $field('description') }}" maxlength="2000" rows="3"
                                    class="form-control @error($errorKey('description')) is-invalid @enderror">{{ $row['description'] ?? '' }}</textarea>
                                @error($errorKey('description'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <a href="#" class="reset more-item js-reset-education">Reset</a>
                </div>
            </div>
        </div>
    </div>
</div>
