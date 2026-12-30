<?php

namespace App\Http\Controllers\Patient;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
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
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:50'],
            'tab' => ['nullable', 'in:upcoming,cancelled,completed'],
        ]);
        $search = trim($filters['search'] ?? '');
        $tab = $filters['tab'] ?? 'upcoming';

        $statuses = [
            'upcoming' => [BookingStatus::Pending, BookingStatus::Confirmed],
            'cancelled' => [BookingStatus::Cancelled],
            'completed' => [BookingStatus::Completed],
        ];

        $tabs = [];

        foreach ($statuses as $name => $list) {
            $query = $this->bookings($request->user())->whereIn('status', $list);

            // Upcoming shows the soonest appointment first.
            if ($name === 'upcoming') {
                $query->reorder('appointment_date')->orderBy('start_time');
            }

            $tabs[$name] = $this->search($query, $search)
                ->paginate(10, ['*'], $name.'_page')
                ->withQueryString()
                ->appends('tab', $name);
        }

        return view('patient.dashboard.bookings.appointments', compact('tabs', 'tab', 'search'));
    }

    public function show(Request $request, Booking $booking): View
    {
        abort_unless($booking->patient_id === $request->user()->id, 404);

        return view('patient.dashboard.bookings.show', ['booking' => $booking->load(['payment', 'doctor'])]);
    }

    private function bookings(User $patient): Builder
    {
        return Booking::query()
            ->where('patient_id', $patient->id)
            ->with(['payment', 'doctor:id,first_name,last_name,display_name,profile_photo,email,phone'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('start_time');
    }

    /** Matches a booking number (e.g. "APT000012") or the doctor's name. */
    private function search(Builder $query, string $search): Builder
    {
        if ($search === '') {
            return $query;
        }

        if (preg_match('/^#?(?:apt)?0*(\d+)$/i', $search, $matches)) {
            return $query->whereKey($matches[1]);
        }

        $words = preg_split('/\s+/', preg_replace('/^dr\b\.?\s*/i', '', $search), -1, PREG_SPLIT_NO_EMPTY);

        return $query->whereHas('doctor', function (Builder $doctor) use ($words) {
            foreach ($words as $word) {
                $doctor->where(fn (Builder $name) => $name
                    ->whereLike('first_name', "%{$word}%")
                    ->orWhereLike('last_name', "%{$word}%")
                    ->orWhereLike('display_name', "%{$word}%"));
            }
        });
    }
}
