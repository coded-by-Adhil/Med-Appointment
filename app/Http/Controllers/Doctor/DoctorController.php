<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\DoctorProfileUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DoctorController extends Controller
{
   public function DoctorDashboard(){
    return view('doctor.index');
   }
    // End Method

   public function DoctorProfile(Request $request){
    $doctor = $request->user()->load(['languages', 'memberships']);

    return view('doctor.dashboard.profile.doctor_profile', compact('doctor'));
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


    public function DoctorExperience(){
        return view('doctor.dashboard.profile.doctor_experience');
   }
    // End Method 

    public function DoctorEducation(){
        return view('doctor.dashboard.profile.doctor_education');
   }
    // End Method 

    public function DoctorClinics(){

        return view('doctor.dashboard.profile.doctor_clinics');

   }
    // End Method 

  public function DoctorHours(){

    return view('doctor.dashboard.profile.doctor_hours');

   }
    // End Method 


}

?>