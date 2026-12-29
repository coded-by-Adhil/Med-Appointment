<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\BookingStatus;
use App\Enums\WeekDay;
use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\DoctorBusinessHoursUpdateRequest;
use App\Http\Requests\Doctor\DoctorClinicUpdateRequest;
use App\Http\Requests\Doctor\DoctorEducationUpdateRequest;
use App\Http\Requests\Doctor\DoctorExperienceUpdateRequest;
use App\Http\Requests\Doctor\DoctorPasswordUpdateRequest;
use App\Http\Requests\Doctor\DoctorProfileUpdateRequest;
use App\Http\Requests\Doctor\DoctorSpecialityServicesUpdateRequest;
use App\Models\Booking;
use App\Models\DoctorBusinessHour;
use App\Models\DoctorService;
use App\Models\Speciality;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DoctorController extends Controller
{
   public function DoctorDashboard(Request $request){
    $mine = fn () => Booking::query()->where('doctor_id', $request->user()->id);
    $active = fn () => $mine()->where('status', '!=', BookingStatus::Cancelled);
    $today = now(config('booking.timezone'))->toDateString();
    $with = ['payment', 'patient:id,first_name,last_name,profile_photo'];

    return view('doctor.index', [
        'totalPatients' => $active()->distinct()->count('patient_id'),
        'patientsToday' => $active()->whereDate('appointment_date', $today)->distinct()->count('patient_id'),
        'appointmentsToday' => $active()->whereDate('appointment_date', $today)->count(),
        'requests' => $mine()->where('status', BookingStatus::Pending)->with($with)
            ->orderBy('appointment_date')->orderBy('start_time')->limit(5)->get(),
        'nextBooking' => $mine()->where('status', BookingStatus::Confirmed)->whereDate('appointment_date', '>=', $today)
            ->with($with)->orderBy('appointment_date')->orderBy('start_time')->first(),
        'invoices' => $mine()->with($with)->latest('id')->limit(5)->get(),
    ]);
   }
    // End Method

   public function DoctorProfile(Request $request){
    $doctor = $request->user()->load(['languages', 'memberships']);

    return view('doctor.dashboard.profile.doctor_profile', compact('doctor'));
   }
    // End Method

    public function DoctorChangePassword(){
        return view('doctor.dashboard.changepassword.change_password');
    }
    // End Method

    public function DoctorPasswordUpdate(DoctorPasswordUpdateRequest $request){
        $doctor = $request->user();

        // The old password was checked against this doctor's own saved password.
        // The "hashed" cast on User stores the new one as a hash.
        $doctor->password = $request->validated('password');
        $doctor->save();

        // Sign the doctor out everywhere: this browser, other devices and "remember me".
        Auth::guard('web')->logout();

        if (config('session.driver') === 'database') {
            DB::connection(config('session.connection'))
                ->table(config('session.table', 'sessions'))
                ->where('user_id', $doctor->id)
                ->delete();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('status', 'Your password has been changed. Please log in with your new password.');
    }
    // End Method


    public function SpecialitiesServices(Request $request){
        $doctor = $request->user()->load('doctorSpecialities.services');
        $specialities = Speciality::query()->orderBy('name')->get(['id', 'name']);

        return view('doctor.dashboard.services.specialities_services', compact('doctor', 'specialities'));
    }

        // End Method

    public function SpecialitiesServicesUpdate(DoctorSpecialityServicesUpdateRequest $request){
        $doctor = $request->user();
        $groups = $request->validated()['specialities'] ?? [];

        DB::transaction(function () use ($doctor, $groups) {
            $keepSpecialityIds = [];
            $keepServiceIds = [];

            foreach ($groups as $group) {
                // One row per speciality for each doctor: reuse it when it already exists.
                $doctorSpeciality = $doctor->doctorSpecialities()->firstOrCreate([
                    'speciality_id' => (int) $group['speciality_id'],
                ]);
                $keepSpecialityIds[] = $doctorSpeciality->id;

                foreach ($group['services'] as $row) {
                    // A saved service keeps its id (only this doctor's services can match), even
                    // when it was moved to another speciality, so appointments can point at it.
                    $service = ! empty($row['id'])
                        ? DoctorService::query()->ownedBy($doctor)->findOrFail($row['id'])
                        : new DoctorService;

                    $service->fill([
                        'name' => $row['name'],
                        'price' => $row['price'],
                        'about' => $row['about'] ?? null,
                    ]);
                    $service->doctor_speciality_id = $doctorSpeciality->id;
                    $service->save();

                    $keepServiceIds[] = $service->id;
                }
            }

            // Services, then specialities, the doctor deleted from the page.
            DoctorService::query()->ownedBy($doctor)->whereNotIn('id', $keepServiceIds)->delete();
            $doctor->doctorSpecialities()->whereNotIn('id', $keepSpecialityIds)->delete();
        });

        return redirect()->route('specialities.services')->with('success', 'Specialities and services updated successfully.');
    }

        // End Method


   public function DoctorProfileUpdate(DoctorProfileUpdateRequest $request){
    $doctor = $request->user();
    $data = $request->validated();
    $oldPhoto = $doctor->profile_photo;

    // Store a new photo first, so a failed upload changes nothing.
    $newPhoto = $request->hasFile('photo')
        ? $request->file('photo')->store('doctor-photos', 'public')
        : null;

    try {
        DB::transaction(function () use ($doctor, $data, $newPhoto, $request) {
            $doctor->fill(Arr::only($data, [
                'first_name', 'last_name', 'display_name', 'designation', 'phone', 'email',
            ]));

            if ($doctor->isDirty('email')) {
                $doctor->email_verified_at = null;
            }

            if ($newPhoto) {
                $doctor->profile_photo = $newPhoto;
            } elseif ($request->boolean('remove_photo')) {
                $doctor->profile_photo = null;
            }

            $doctor->save();

            // Languages and memberships always belong to the logged-in doctor.
            $doctor->languages()->delete();
            $doctor->languages()->createMany(
                array_map(fn (string $language) => ['language' => $language], $data['languages'])
            );

            $doctor->memberships()->delete();
            $doctor->memberships()->createMany(
                array_map(fn (array $membership) => [
                    'title' => $membership['title'],
                    'about' => $membership['about'] ?? null,
                ], $data['memberships'] ?? [])
            );
        });
    } catch (Throwable $e) {
        if ($newPhoto) {
            Storage::disk('public')->delete($newPhoto);
        }

        throw $e;
    }

    // Remove the old photo file once it is no longer used.
    if ($oldPhoto && $oldPhoto !== $doctor->profile_photo) {
        Storage::disk('public')->delete($oldPhoto);
    }

    return redirect()->route('doctor.profile')->with('success', 'Profile updated successfully.');
   }
    // End Method


    public function DoctorExperience(Request $request){
        $doctor = $request->user()->load('experiences');

        return view('doctor.dashboard.profile.doctor_experience', compact('doctor'));
   }
    // End Method

    public function DoctorExperienceUpdate(DoctorExperienceUpdateRequest $request){
        $doctor = $request->user();
        $rows = $request->validated()['experiences'] ?? [];

        $storedFiles = [];   // new logos saved during this request
        $filesToDelete = []; // old logos to remove once everything is saved

        try {
            DB::transaction(function () use ($doctor, $rows, $request, &$storedFiles, &$filesToDelete) {
                $keepIds = [];

                foreach ($rows as $key => $row) {
                    // An id is only accepted if it belongs to this doctor (checked again here).
                    $experience = ! empty($row['id'])
                        ? $doctor->experiences()->findOrFail($row['id'])
                        : $doctor->experiences()->make();

                    $isCurrent = (bool) $row['is_current'];

                    $experience->fill([
                        'title' => $row['title'] ?? null,
                        'hospital' => $row['hospital'],
                        'location' => $row['location'],
                        'employment_type' => (int) $row['employment_type'],
                        'job_description' => $row['job_description'],
                        'start_date' => Carbon::createFromFormat('d/m/Y', $row['start_date'])->startOfDay(),
                        'end_date' => $isCurrent ? null : Carbon::createFromFormat('d/m/Y', $row['end_date'])->startOfDay(),
                        'is_current' => $isCurrent,
                    ]);

                    $oldLogo = $experience->hospital_logo;
                    if ($request->hasFile("experiences.$key.logo")) {
                        $experience->hospital_logo = $storedFiles[] = $request->file("experiences.$key.logo")
                            ->store('doctor-experience-logos', 'public');
                    } elseif (! empty($row['remove_logo'])) {
                        $experience->hospital_logo = null;
                    }
                    if ($oldLogo && $oldLogo !== $experience->hospital_logo) {
                        $filesToDelete[] = $oldLogo;
                    }

                    $experience->save();
                    $keepIds[] = $experience->id;
                }

                // Entries the doctor deleted from the page.
                $removed = $doctor->experiences()->whereNotIn('id', $keepIds)->get();
                foreach ($removed as $experience) {
                    if ($experience->hospital_logo) {
                        $filesToDelete[] = $experience->hospital_logo;
                    }
                    $experience->delete();
                }
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($storedFiles);

            throw $e;
        }

        Storage::disk('public')->delete($filesToDelete);

        return redirect()->route('doctor.experience')->with('success', 'Experience updated successfully.');
   }
    // End Method

    public function DoctorEducation(Request $request){
        $doctor = $request->user()->load('educations');

        return view('doctor.dashboard.profile.doctor_education', compact('doctor'));
   }
    // End Method

    public function DoctorEducationUpdate(DoctorEducationUpdateRequest $request){
        $doctor = $request->user();
        $rows = $request->validated()['educations'] ?? [];

        $storedFiles = [];   // new logos saved during this request
        $filesToDelete = []; // old logos to remove once everything is saved

        try {
            DB::transaction(function () use ($doctor, $rows, $request, &$storedFiles, &$filesToDelete) {
                $keepIds = [];

                foreach ($rows as $key => $row) {
                    // An id is only accepted if it belongs to this doctor (checked again here).
                    $education = ! empty($row['id'])
                        ? $doctor->educations()->findOrFail($row['id'])
                        : $doctor->educations()->make();

                    $education->fill([
                        'institution' => $row['institution'],
                        'course' => $row['course'],
                        'start_date' => Carbon::createFromFormat('d/m/Y', $row['start_date'])->startOfDay(),
                        'end_date' => Carbon::createFromFormat('d/m/Y', $row['end_date'])->startOfDay(),
                        'description' => $row['description'],
                    ]);

                    $oldLogo = $education->institution_logo;
                    if ($request->hasFile("educations.$key.logo")) {
                        $education->institution_logo = $storedFiles[] = $request->file("educations.$key.logo")
                            ->store('doctor-education-logos', 'public');
                    } elseif (! empty($row['remove_logo'])) {
                        $education->institution_logo = null;
                    }
                    if ($oldLogo && $oldLogo !== $education->institution_logo) {
                        $filesToDelete[] = $oldLogo;
                    }

                    $education->save();
                    $keepIds[] = $education->id;
                }

                // Entries the doctor deleted from the page.
                $removed = $doctor->educations()->whereNotIn('id', $keepIds)->get();
                foreach ($removed as $education) {
                    if ($education->institution_logo) {
                        $filesToDelete[] = $education->institution_logo;
                    }
                    $education->delete();
                }
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($storedFiles);

            throw $e;
        }

        Storage::disk('public')->delete($filesToDelete);

        return redirect()->route('doctor.education')->with('success', 'Education updated successfully.');
   }
    // End Method

    public function DoctorClinics(Request $request){
        $doctor = $request->user()->load('clinics.images');

        return view('doctor.dashboard.profile.doctor_clinics', compact('doctor'));
   }
    // End Method

    public function DoctorClinicsUpdate(DoctorClinicUpdateRequest $request){
        $doctor = $request->user();
        $rows = $request->validated()['clinics'] ?? [];

        $storedFiles = [];   // new logos and photos saved during this request
        $filesToDelete = []; // old files to remove once everything is saved

        try {
            DB::transaction(function () use ($doctor, $rows, $request, &$storedFiles, &$filesToDelete) {
                $keepIds = [];

                foreach ($rows as $key => $row) {
                    // An id is only accepted if it belongs to this doctor (checked again here).
                    $clinic = ! empty($row['id'])
                        ? $doctor->clinics()->findOrFail($row['id'])
                        : $doctor->clinics()->make();

                    $clinic->fill([
                        'name' => $row['name'],
                        'location' => $row['location'],
                        'address' => $row['address'],
                    ]);

                    $oldLogo = $clinic->logo;
                    if ($request->hasFile("clinics.$key.logo")) {
                        $clinic->logo = $storedFiles[] = $request->file("clinics.$key.logo")
                            ->store('doctor-clinic-logos', 'public');
                    } elseif (! empty($row['remove_logo'])) {
                        $clinic->logo = null;
                    }
                    if ($oldLogo && $oldLogo !== $clinic->logo) {
                        $filesToDelete[] = $oldLogo;
                    }

                    $clinic->save();
                    $keepIds[] = $clinic->id;

                    // Gallery photos the doctor removed (only this clinic's photos can match).
                    if (! empty($row['remove_images'])) {
                        $removed = $clinic->images()->whereIn('id', $row['remove_images'])->get();
                        foreach ($removed as $image) {
                            $filesToDelete[] = $image->image;
                            $image->delete();
                        }
                    }

                    // New gallery photos.
                    foreach ($request->file("clinics.$key.gallery") ?? [] as $file) {
                        $clinic->images()->create([
                            'image' => $storedFiles[] = $file->store('doctor-clinic-gallery', 'public'),
                        ]);
                    }
                }

                // Clinics the doctor deleted from the page, with their logo and photos.
                $removedClinics = $doctor->clinics()->whereNotIn('id', $keepIds)->with('images')->get();
                foreach ($removedClinics as $clinic) {
                    if ($clinic->logo) {
                        $filesToDelete[] = $clinic->logo;
                    }
                    foreach ($clinic->images as $image) {
                        $filesToDelete[] = $image->image;
                    }
                    $clinic->delete(); // its image rows are removed by the database (cascade)
                }
            });
        } catch (Throwable $e) {
            Storage::disk('public')->delete($storedFiles);

            throw $e;
        }

        Storage::disk('public')->delete($filesToDelete);

        return redirect()->route('doctor.clinics')->with('success', 'Clinics updated successfully.');
   }
    // End Method

  public function DoctorHours(Request $request){
    $doctor = $request->user()->load('businessHours');

    return view('doctor.dashboard.profile.doctor_hours', compact('doctor'));
   }
    // End Method

  public function DoctorHoursUpdate(DoctorBusinessHoursUpdateRequest $request){
    $doctor = $request->user();
    $hours = $request->validated()['hours'];

    // One row per day of the week: update it, or create it the first time.
    DB::transaction(function () use ($doctor, $hours) {
        foreach (WeekDay::cases() as $day) {
            $row = $hours[$day->value];
            $isOpen = (bool) $row['is_open'];

            $doctor->businessHours()->updateOrCreate(
                ['day_of_week' => $day->value],
                [
                    'is_open' => $isOpen,
                    'start_time' => $isOpen ? Carbon::createFromFormat('!'.DoctorBusinessHour::DISPLAY_FORMAT, $row['start_time'])->format('H:i:s') : null,
                    'end_time' => $isOpen ? Carbon::createFromFormat('!'.DoctorBusinessHour::DISPLAY_FORMAT, $row['end_time'])->format('H:i:s') : null,
                ]
            );
        }
    });

    return redirect()->route('doctor.hours')->with('success', 'Business hours updated successfully.');
   }
    // End Method


}

?>