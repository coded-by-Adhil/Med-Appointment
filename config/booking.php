<?php

return [
    // Clinic hours are local times, so "today" and "now" for bookings use this zone.
    'timezone' => env('BOOKING_TIMEZONE', 'Asia/Kolkata'),

    // Length of one appointment, in minutes.
    'slot_minutes' => 30,

    // How many days ahead a patient can book (today included).
    'days_ahead' => 30,
];
