<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\DemoDoctorProfile;
use Illuminate\View\View;

class HomeController extends Controller
{
    /** Most doctors shown in the home page slider, to keep the page light. */
    private const FEATURED_DOCTORS = 12;

    /**
     * Public home page.
     */
    public function index(): View
    {
        // Only the columns the cards show. Related data is loaded in one query per
        // table (not one per doctor), and the lowest price is worked out by the database.
        $doctors = User::query()
            ->select(['id', 'first_name', 'last_name', 'display_name', 'designation', 'profile_photo', 'is_available', 'speciality_id'])
            ->where('role', UserRole::Doctor)
            ->withMin('services', 'price')
            ->with([
                'speciality:id,name',
                'doctorSpecialities:id,user_id,speciality_id',
                'doctorSpecialities.speciality:id,name',
                'clinics:id,user_id,name,location',
            ])
            ->orderByDesc('is_available')
            ->orderByDesc('id')
            ->limit(self::FEATURED_DOCTORS)
            ->get();

        return view('frontend.index', compact('doctors'));
    }

    /**
     * Public profile of one doctor.
     */
    public function DoctorDetails(string $id): View
    {
        // Patients and unknown ids give a 404. Only the columns the page shows are
        // loaded, with one query per related table. "email" is only used to spot
        // sample doctors and is never printed.
        $doctor = User::query()
            ->select(['id', 'first_name', 'last_name', 'email', 'display_name', 'designation', 'profile_photo', 'is_available', 'speciality_id'])
            ->where('role', UserRole::Doctor)
            ->with([
                'speciality:id,name',
                'languages:id,user_id,language',
                'memberships:id,user_id,title,about',
                'experiences:id,user_id,hospital_logo,title,hospital,location,employment_type,job_description,start_date,end_date,is_current',
                'educations:id,user_id,institution_logo,institution,course,start_date,end_date,description',
                'clinics:id,user_id,logo,name,location,address',
                'clinics.images:id,doctor_clinic_id,image',
                'businessHours:id,user_id,day_of_week,is_open,start_time,end_time',
                'doctorSpecialities:id,user_id,speciality_id',
                'doctorSpecialities.speciality:id,name',
                'doctorSpecialities.services:id,doctor_speciality_id,name,price',
            ])
            ->findOrFail($id);

        // Sample doctors get demo content for whatever they have not filled in.
        // Real doctors only ever show what is saved in the database.
        $isDemo = str_ends_with($doctor->email, DemoDoctorProfile::EMAIL_DOMAIN);

        if ($isDemo) {
            DemoDoctorProfile::fill($doctor);
        }

        return view('frontend.doctor_details', compact('doctor', 'isDemo'));
    }


      public function DoctorBooking($id){

        return view('frontend.doctor_booking');
        
    }   
    //end method 

}
