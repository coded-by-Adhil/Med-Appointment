<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\AppointmentType;
use App\Enums\BookingStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Support\BookingRules;
use App\Support\BookingSlots;
use App\Support\CardDetails;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Booking steps for a logged-in patient: 1 speciality and services, 2 type,
 * 3 date and time, 4 information, 5 payment. Each step is kept in the session;
 * nothing is saved until the payment step succeeds.
 */
class BookingController extends Controller
{
    public function show(Request $request, int $id, int $step = 1): View|RedirectResponse
    {
        $doctor = $this->doctor($id);
        $patient = $request->user();
        $data = $request->session()->get($this->key($id), []);

        // A step opens only when all steps before it are still valid.
        if ($redirect = $this->firstInvalidStep($doctor, $patient, $data, $step)) {
            return $redirect;
        }

        $slots = $step === 3 ? BookingSlots::all($doctor, $patient) : [];
        $date = $request->query('date', $data[3]['date'] ?? null);
        $date = is_string($date) && isset($slots[$date]) ? $date : array_key_first($slots);

        return view('frontend.doctor_booking', [
            'step' => $step,
            'doctor' => $doctor,
            'patient' => $patient,
            'data' => $data,
            'summary' => $this->summary($doctor, $data),
            'slots' => $slots,
            'date' => $date,
        ]);
    }

    public function store(Request $request, int $id, int $step): RedirectResponse
    {
        $doctor = $this->doctor($id);
        $patient = $request->user();
        $key = $this->key($id);
        $data = $request->session()->get($key, []);

        if ($redirect = $this->firstInvalidStep($doctor, $patient, $data, $step)) {
            return $redirect;
        }

        if ($step === 5) {
            return $this->pay($request, $doctor, $patient, $data);
        }

        $rules = BookingRules::for($step, $doctor, $patient, $request->all());

        if ($step === 4) {
            $rules['attachment'] = ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'];
        }

        $valid = $request->validate($rules, BookingRules::messages());

        if ($step === 4) {
            unset($valid['attachment']);
            $old = $data[4]['attachment'] ?? null;
            $valid['attachment'] = $old;

            if ($request->hasFile('attachment')) {
                $valid['attachment'] = $request->file('attachment')->store('booking-attachments', 'local');

                if ($old) {
                    Storage::disk('local')->delete($old);
                }
            }
        }

        $data[$step] = $valid;
        $request->session()->put($key, $data);

        return redirect()->route('doctor.booking', [$id, $step + 1]);
    }

    /**
     * Last page of the steps. Only the patient who booked can see it.
     */
    public function confirmation(Request $request, Booking $booking): View
    {
        abort_unless($booking->patient_id === $request->user()->id, 404);

        return view('frontend.doctor_booking', [
            'step' => 6,
            'doctor' => $this->doctor($booking->doctor_id, false),
            'booking' => $booking->load('payment'),
        ]);
    }

    private function pay(Request $request, User $doctor, User $patient, array $data): RedirectResponse
    {
        // Card fields are never flashed back to the form or saved in the session (see bootstrap/app.php).
        $card = $request->validate(CardDetails::rules() + ['amount' => ['required', 'numeric']]);

        $summary = $this->summary($doctor, $data);

        if (abs((float) $card['amount'] - $summary['total']) > 0.001) {
            return back()->with('error', 'The price has changed. Please check the new total and pay again.');
        }

        try {
            $booking = DB::transaction(function () use ($doctor, $patient, $data, $summary, $card) {
                // One booking at a time for this doctor and patient, so a slot cannot be taken twice.
                User::whereKey([$doctor->id, $patient->id])->orderBy('id')->lockForUpdate()->get(['id']);

                $time = $data[3]['time'];
                $date = $data[3]['date'];

                if (! in_array($time, BookingSlots::all($doctor, $patient)[$date] ?? [], true)) {
                    return null;
                }

                $booking = Booking::create($data[4] + [
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'doctor_clinic_id' => $summary['clinic']?->id,
                    'speciality_name' => $summary['speciality'],
                    'services' => $summary['services'],
                    'appointment_type' => $summary['type'],
                    'clinic_name' => $summary['clinic']?->name,
                    'clinic_address' => $summary['clinic']?->address,
                    'appointment_date' => $date,
                    'start_time' => $time.':00',
                    'end_time' => date('H:i:s', strtotime($time) + config('booking.slot_minutes') * 60),
                    'total_amount' => $summary['total'],
                    'status' => BookingStatus::Pending,
                    'slot_key' => "{$doctor->id}|{$date}|{$time}",
                ]);

                $digits = CardDetails::digits($card['card_number']);

                $booking->payment()->create([
                    'card_holder' => $card['card_holder'],
                    'card_brand' => CardDetails::brand($digits),
                    'card_last4' => substr($digits, -4),
                    'transaction_id' => 'TXN-'.Str::upper(Str::random(16)),
                    'amount' => $summary['total'],
                    'status' => Payment::PAID,
                    'paid_at' => now(),
                ]);

                return $booking;
            });
        } catch (UniqueConstraintViolationException) {
            $booking = null;
        }

        if (! $booking) {
            return redirect()->route('doctor.booking', [$doctor->id, 3])
                ->with('error', 'Sorry, that time was just booked. Please choose another one. You have not been charged.');
        }

        $request->session()->forget($this->key($doctor->id));

        return redirect()->route('patient.bookings.confirmation', $booking);
    }

    private function firstInvalidStep(User $doctor, User $patient, array $data, int $step): ?RedirectResponse
    {
        for ($i = 1; $i < $step; $i++) {
            $input = $data[$i] ?? [];
            $validator = Validator::make($input, BookingRules::for($i, $doctor, $patient, $input), BookingRules::messages());

            if (! isset($data[$i]) || $validator->fails()) {
                return redirect()->route('doctor.booking', [$doctor->id, $i])
                    ->with('error', isset($data[$i]) ? $validator->errors()->first() : 'Please complete this step first.');
            }
        }

        return null;
    }

    /**
     * What has been chosen so far, with names and prices read from the database.
     */
    private function summary(User $doctor, array $data): array
    {
        $speciality = $doctor->doctorSpecialities->firstWhere('id', (int) ($data[1]['speciality'] ?? 0));
        $chosen = array_map('intval', $data[1]['services'] ?? []);
        $services = $speciality
            ? $speciality->services->whereIn('id', $chosen)
                ->map(fn ($service) => ['id' => $service->id, 'name' => $service->name, 'price' => $service->price])
                ->values()->all()
            : [];
        $type = AppointmentType::tryFrom((int) ($data[2]['appointment_type'] ?? 0));

        return [
            'speciality' => $speciality ? ucfirst($speciality->speciality->name) : null,
            'services' => $services,
            'total' => round(array_sum(array_column($services, 'price')), 2),
            'type' => $type,
            'clinic' => $type === AppointmentType::Clinic
                ? $doctor->clinics->firstWhere('id', (int) ($data[2]['clinic_id'] ?? 0))
                : null,
            'date' => $data[3]['date'] ?? null,
            'time' => $data[3]['time'] ?? null,
        ];
    }

    private function doctor(int $id, bool $bookable = true): User
    {
        $doctor = User::query()
            ->where('role', UserRole::Doctor)
            ->with(['clinics', 'speciality:id,name', 'doctorSpecialities.speciality:id,name', 'doctorSpecialities.services'])
            ->findOrFail($id);

        if ($bookable && ! $doctor->is_available) {
            abort(redirect()->route('doctor.details', $id)->with('error', 'This doctor is not taking appointments right now.'));
        }

        return $doctor;
    }

    private function key(int $doctorId): string
    {
        return "booking.{$doctorId}";
    }
}
