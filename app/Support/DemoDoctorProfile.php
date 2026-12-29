<?php

namespace App\Support;

use App\Enums\EmploymentType;
use App\Enums\WeekDay;
use App\Models\DoctorBusinessHour;
use App\Models\DoctorEducation;
use App\Models\DoctorExperience;
use App\Models\DoctorLanguage;
use App\Models\DoctorMembership;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

/**
 * Demo content for the sample doctors (see SampleDoctorSeeder) on the doctor
 * details page. It only fills sections that have nothing saved, and it is never
 * written to the database.
 */
class DemoDoctorProfile
{
    /** Sample doctors are recognised by their email address. */
    public const EMAIL_DOMAIN = '@sample.example.com';

    public static function fill(User $doctor): void
    {
        $demo = [
            'languages' => fn (): array => [
                new DoctorLanguage(['language' => 'English']),
                new DoctorLanguage(['language' => 'Malayalam']),
            ],
            'experiences' => fn (): array => [
                new DoctorExperience([
                    'title' => 'Consultant', 'hospital' => 'City General Hospital (Demo)', 'location' => 'Kochi',
                    'employment_type' => EmploymentType::FullTime, 'start_date' => '2018-06-01', 'is_current' => true,
                    'job_description' => 'Experienced in a wide variety of medical settings, with particular expertise in diagnostics and patient care.',
                ]),
                new DoctorExperience([
                    'title' => 'Junior Resident', 'hospital' => 'Hill Medical Hospital (Demo)', 'location' => 'Kozhikode',
                    'employment_type' => EmploymentType::FullTime, 'start_date' => '2015-04-01', 'end_date' => '2018-05-01', 'is_current' => false,
                    'job_description' => 'Outpatient and emergency care as part of a multidisciplinary team.',
                ]),
            ],
            'educations' => fn (): array => [
                new DoctorEducation([
                    'institution' => 'Government Medical College (Demo)', 'course' => 'MBBS',
                    'start_date' => '2009-08-01', 'end_date' => '2015-03-01',
                    'description' => 'Undergraduate medical degree with a one year internship.',
                ]),
            ],
            'memberships' => fn (): array => [
                new DoctorMembership(['title' => 'Indian Medical Association (Demo)', 'about' => 'Member of the national association of physicians.']),
            ],
            'businessHours' => fn (): array => array_map(fn (WeekDay $day): DoctorBusinessHour => new DoctorBusinessHour([
                'day_of_week' => $day,
                'is_open' => $day !== WeekDay::Sunday,
                'start_time' => '09:00:00',
                'end_time' => '17:00:00',
            ]), WeekDay::cases()),
        ];

        foreach ($demo as $relation => $entries) {
            if ($doctor->getRelation($relation)->isEmpty()) {
                $doctor->setRelation($relation, new Collection($entries()));
            }
        }
    }
}
