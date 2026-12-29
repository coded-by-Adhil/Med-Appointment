<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookingAttachmentController extends Controller
{
    /**
     * The file a patient attached: only for that patient and that doctor.
     */
    public function __invoke(Request $request, Booking $booking): StreamedResponse
    {
        abort_unless(in_array($request->user()->id, [$booking->patient_id, $booking->doctor_id], true), 404);
        abort_unless($booking->attachment && Storage::disk('local')->exists($booking->attachment), 404);

        return Storage::disk('local')->download(
            $booking->attachment,
            $booking->number.'.'.pathinfo($booking->attachment, PATHINFO_EXTENSION),
        );
    }
}
