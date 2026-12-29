<?php

namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PatientBookingController extends Controller
{
    public function dashboard(Request $request): View
    {
        $bookings = $this->bookings($request->user())->limit(10)->get();
        $today = now(config('booking.timezone'))->toDateString();

        [$upcoming, $past] = $this->bookings($request->user())->limit(50)->get()->partition(
            fn (Booking $booking) => $booking->appointment_date->format('Y-m-d') >= $today && $booking->status->next() !== []
        );

        return view('patient.index', [
            'bookings' => $bookings,
            'upcoming' => $upcoming->sortBy(fn (Booking $b) => $b->appointment_date->format('Y-m-d').$b->start_time)->take(4),
            'past' => $past->take(4),
        ]);
    }

    public function index(Request $request): View
    {
        $bookings = $this->bookings($request->user())->paginate(10);

        return view('patient.dashboard.bookings.index', compact('bookings'));
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->patient_id === $request->user()->id, 404);

        return view('patient.dashboard.bookings.show', ['booking' => $booking->load(['payment', 'doctor'])]);
    }

    private function bookings(User $patient)
    {
        return Booking::query()
            ->where('patient_id', $patient->id)
            ->with(['payment', 'doctor:id,first_name,last_name,display_name,profile_photo'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time');
    }
}
