<?php

namespace App\Http\Controllers\Doctor;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DoctorAppointmentController extends Controller
{
    public function index(Request $request): View
    {
        $status = collect(BookingStatus::cases())->first(fn (BookingStatus $s) => strtolower($s->name) === $request->query('status'));

        $bookings = Booking::query()
            ->where('doctor_id', $request->user()->id)
            ->when($status, fn ($query) => $query->where('status', $status))
            ->with(['payment', 'patient:id,first_name,last_name,profile_photo'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time')
            ->paginate(10)
            ->withQueryString();

        return view('doctor.dashboard.appointments.index', compact('bookings', 'status'));
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->doctor_id === $request->user()->id, 404);

        return view('doctor.dashboard.appointments.show', ['booking' => $booking->load(['payment', 'doctor'])]);
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($booking->doctor_id === $request->user()->id, 404);

        $status = BookingStatus::from((int) $request->validate([
            'status' => ['required', Rule::enum(BookingStatus::class)],
        ])['status']);

        if (! in_array($status, $booking->status->next(), true)) {
            return back()->with('error', "A {$booking->status->label()} appointment cannot be changed to {$status->label()}.");
        }

        if ($status === BookingStatus::Completed && ! $booking->hasStarted()) {
            return back()->with('error', 'An appointment can be completed only after its start time.');
        }

        DB::transaction(function () use ($booking, $status) {
            $booking->status = $status;

            if ($status === BookingStatus::Cancelled) {
                $booking->slot_key = null; // the time can be booked again
                $booking->payment()->update(['status' => Payment::REFUNDED]);
            }

            $booking->save();
        });

        return back()->with('success', "Appointment {$booking->number} is now {$status->label()}.");
    }
}
