<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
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
}
