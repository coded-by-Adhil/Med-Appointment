{{--
    One clinic (accordion item) on Profile Settings > Clinics.
    $key      array key used in the field names (clinics[$key][...]); "__KEY__" in the "Add New" template
    $row      field values: saved values, or what was typed before a failed save
    $saved    the saved DoctorClinic for this row (with its images), or null for a new one
    $open     whether the item starts expanded
--}}
@php
    $row = is_array($row ?? null) ? $row : [];
    $field = fn (string $name) => "clinics[{$key}][{$name}]";
    $errorKey = fn (string $name) => "clinics.{$key}.{$name}";

    $name = trim((string) ($row['name'] ?? ''));
    $location = trim((string) ($row['location'] ?? ''));
    $label = $name === ''
        ? (empty($row['id']) ? 'New Clinic' : 'Clinic')
        : $name.($location !== '' ? ', '.$location : '');

    $logoUrl = $saved?->logoUrl();

    // Saved photos, minus any the doctor removed before a failed save (those stay marked for removal).
    $removedImageIds = array_map('intval', (array) ($row['remove_images'] ?? []));
    $images = $saved ? $saved->images->reject(fn ($image) => in_array($image->id, $removedImageIds, true)) : collect();

    $galleryErrors = array_unique(array_merge(
        $errors->get($errorKey('gallery')),
        \Illuminate\Support\Arr::flatten($errors->get($errorKey('gallery').'.*')),
    ));
@endphp

<div class="user-accordion-item js-clinic-item" data-saved-images="{{ $images->count() }}">
    <a href="#" class="accordion-wrap {{ $open ? '' : 'collapsed' }}" data-bs-toggle="collapse" data-bs-target="#clinic-{{ $key }}">{{ $label }}<span class="js-delete-clinic">Delete</span></a>
    <div class="accordion-collapse collapse {{ $open ? 'show' : '' }}" id="clinic-{{ $key }}" data-bs-parent="#list-accord">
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
                                            <img src="{{ $logoUrl }}" alt="Clinic logo">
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
                        <div class="col-md-12">
                            <div class="form-wrap">
                                <label class="col-form-label">Clinic Name <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('name') }}" maxlength="150" value="{{ $row['name'] ?? '' }}"
                                    class="form-control @error($errorKey('name')) is-invalid @enderror">
                                @error($errorKey('name'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Location <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('location') }}" maxlength="150" value="{{ $row['location'] ?? '' }}" placeholder="Area or city, e.g. Kakkanad, Kochi"
                                    class="form-control @error($errorKey('location')) is-invalid @enderror">
                                @error($errorKey('location'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-wrap">
                                <label class="col-form-label">Address <span class="text-danger">*</span></label>
                                <input type="text" name="{{ $field('address') }}" maxlength="255" value="{{ $row['address'] ?? '' }}" placeholder="Building, street, PIN code"
                                    class="form-control @error($errorKey('address')) is-invalid @enderror">
                                @error($errorKey('address'))
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-12">
                            <div class="form-wrap">
                                <label class="col-form-label">Gallery</label>
                                <div class="drop-file">
                                    <p>Drop files or Click to upload</p>
                                    <input type="file" name="{{ $field('gallery') }}[]" multiple class="js-gallery-input"
                                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                                </div>
                                <p class="form-text mb-0">Up to {{ \App\Models\DoctorClinic::MAX_IMAGES }} photos, each below 4 MB (jpg, png, webp).</p>
                                @foreach ($galleryErrors as $message)
                                    <div class="text-danger small">{{ $message }}</div>
                                @endforeach
                                <div class="js-removed-images">
                                    @foreach ($removedImageIds as $imageId)
                                        <input type="hidden" name="{{ $field('remove_images') }}[]" value="{{ $imageId }}">
                                    @endforeach
                                </div>
                                <div class="view-imgs flex-wrap js-gallery">
                                    @foreach ($images as $image)
                                        <div class="view-img js-saved-image">
                                            <img src="{{ $image->url() }}" alt="Clinic photo">
                                            <a href="#" class="js-remove-saved-image" data-id="{{ $image->id }}">Remove</a>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="text-end">
                    <a href="#" class="reset more-item js-reset-clinic">Reset</a>
                </div>
            </div>
        </div>
    </div>
</div>
