<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\WeekDay;
use App\Models\Speciality;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Made-up doctors for local development, so the home page has something to show.
 *
 * Safe to run more than once. Their emails end in @sample.example.com, and their
 * passwords are random, so nobody can log in as them.
 *
 * Run:    php artisan db:seed --class=SampleDoctorSeeder
 * Remove: User::where('email', 'like', '%@sample.example.com')->delete();
 */
class SampleDoctorSeeder extends Seeder
{
    public function run(): void
    {
        // first name, last name, designation, speciality, clinic, location, service, price, available
        $doctors = [
            ['Anjali', 'Menon', 'MBBS, MD (Cardiology)', 'cardiologist', 'Heart Care Clinic', 'Kochi, Kerala', 'Heart Checkup', 45, true],
            ['Rahul', 'Varma', 'MBBS, DM (Nephrology)', 'nephrologist', 'Kidney Wellness Centre', 'Kozhikode, Kerala', 'Kidney Consultation', 40, true],
            ['Fathima', 'Rahman', 'MBBS, MS (Ophthalmology)', 'ophthalmologist', 'Clear Vision Eye Care', 'Thrissur, Kerala', 'Eye Examination', 25, true],
            ['Arjun', 'Nair', 'MBBS, DM (Hepatology)', 'hepatologist', 'Liver Health Clinic', 'Trivandrum, Kerala', 'Liver Consultation', 50, false],
            ['Meera', 'Pillai', 'MBBS, MD (Cardiology)', 'cardiologist', 'Pulse Point Clinic', 'Kannur, Kerala', 'ECG and Review', 30, true],
            ['Vikram', 'Das', 'MBBS, MS (Ophthalmology)', 'ophthalmologist', 'City Eye Clinic', 'Palakkad, Kerala', 'Vision Test', 20, true],
            ['Neha', 'Kurian', 'MBBS, DM (Nephrology)', 'nephrologist', 'Renal Care Clinic', 'Kottayam, Kerala', 'Dialysis Review', 35, true],
        ];

        foreach ($doctors as [$first, $last, $designation, $specialityName, $clinic, $location, $service, $price, $available]) {
            $email = strtolower($first.'.'.$last).'@sample.example.com';

            if ($existing = User::where('email', $email)->first()) {
                $this->addHours($existing);

                continue;
            }

            $speciality = Speciality::firstOrCreate(['name' => $specialityName]);

            $doctor = new User([
                'first_name' => $first,
                'last_name' => $last,
                'display_name' => "Dr. {$first} {$last}",
                'designation' => $designation,
                'email' => $email,
                'password' => Str::random(40),
                'speciality_id' => $speciality->id,
                'is_available' => $available,
            ]);
            $doctor->role = UserRole::Doctor;
            $doctor->email_verified_at = now();
            $doctor->save();

            $doctor->clinics()->create(['name' => $clinic, 'location' => $location, 'address' => $location]);
            $doctor->doctorSpecialities()->create(['speciality_id' => $speciality->id])
                ->services()->create(['name' => $service, 'price' => $price]);
            $this->addHours($doctor);
        }
    }

    /** Monday to Saturday, 9 to 5, so sample doctors can be booked. */
    private function addHours(User $doctor): void
    {
        if ($doctor->businessHours()->exists()) {
            return;
        }

        foreach (WeekDay::cases() as $day) {
            $open = $day !== WeekDay::Sunday;
            $doctor->businessHours()->create([
                'day_of_week' => $day, 'is_open' => $open,
                'start_time' => $open ? '09:00:00' : null, 'end_time' => $open ? '17:00:00' : null,
            ]);
        }
    }
}
