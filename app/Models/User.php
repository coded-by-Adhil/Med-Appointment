<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Carbon;
use Laravel\Fortify\TwoFactorAuthenticatable;

/**
 * @property int $id
 * @property UserRole $role 1 = patient, 2 = doctor
 * @property string $first_name
 * @property string|null $last_name
 * @property-read string $name
 * @property string $email
 * @property string|null $phone
 * @property Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $profile_photo
 * @property Carbon|null $date_of_birth
 * @property string|null $blood_group
 * @property string|null $address
 * @property string|null $city
 * @property string|null $state
 * @property string|null $country
 * @property string|null $pincode
 * @property string|null $display_name
 * @property string|null $designation
 * @property int|null $speciality_id
 * @property bool $is_available
 * @property string|null $two_factor_secret
 * @property string|null $two_factor_recovery_codes
 * @property Carbon|null $two_factor_confirmed_at
 * @property string|null $remember_token
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
// "role" is deliberately not fillable, so request data can never set it.
// Set it explicitly instead: $user->role = UserRole::Doctor;
#[Fillable([
    'first_name', 'last_name', 'email', 'phone', 'password', 'profile_photo',
    'date_of_birth', 'blood_group', 'address', 'city', 'state', 'country', 'pincode',
    'display_name', 'designation', 'speciality_id', 'is_available',
])]
#[Hidden(['password', 'two_factor_secret', 'two_factor_recovery_codes', 'remember_token'])]
#[Appends(['name'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, TwoFactorAuthenticatable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'role' => UserRole::class,
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'is_available' => 'boolean',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    /**
     * Full name, kept as "name" so existing views and auth code keep working.
     *
     * @return Attribute<string, never>
     */
    protected function name(): Attribute
    {
        return Attribute::get(fn (): string => trim($this->first_name.' '.$this->last_name));
    }

    /**
     * @return BelongsTo<Speciality, $this>
     */
    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }

    /**
     * Languages the doctor speaks.
     *
     * @return HasMany<DoctorLanguage, $this>
     */
    public function languages(): HasMany
    {
        return $this->hasMany(DoctorLanguage::class)->orderBy('id');
    }

    /**
     * The doctor's professional memberships.
     *
     * @return HasMany<DoctorMembership, $this>
     */
    public function memberships(): HasMany
    {
        return $this->hasMany(DoctorMembership::class)->orderBy('id');
    }

    /**
     * The doctor's work experience, current job first, then newest first.
     *
     * @return HasMany<DoctorExperience, $this>
     */
    public function experiences(): HasMany
    {
        return $this->hasMany(DoctorExperience::class)
            ->orderByDesc('is_current')
            ->orderByDesc('start_date')
            ->orderByDesc('id');
    }

    /**
     * The doctor's education, most recently finished first.
     *
     * @return HasMany<DoctorEducation, $this>
     */
    public function educations(): HasMany
    {
        return $this->hasMany(DoctorEducation::class)
            ->orderByDesc('end_date')
            ->orderByDesc('start_date')
            ->orderByDesc('id');
    }

    /**
     * Clinics where the doctor sees patients, in the order they were added.
     *
     * @return HasMany<DoctorClinic, $this>
     */
    public function clinics(): HasMany
    {
        return $this->hasMany(DoctorClinic::class)->orderBy('id');
    }

    /**
     * The doctor's weekly working hours, Monday first (one row per saved day).
     *
     * @return HasMany<DoctorBusinessHour, $this>
     */
    public function businessHours(): HasMany
    {
        return $this->hasMany(DoctorBusinessHour::class)->orderBy('day_of_week');
    }

    /**
     * Specialities the doctor offers ("Specialties & Services"), in the order they were added.
     *
     * @return HasMany<DoctorSpeciality, $this>
     */
    public function doctorSpecialities(): HasMany
    {
        return $this->hasMany(DoctorSpeciality::class)->orderBy('id');
    }

    /**
     * All services the doctor offers, under any of their specialities.
     *
     * @return HasManyThrough<DoctorService, DoctorSpeciality, $this>
     */
    public function services(): HasManyThrough
    {
        return $this->hasManyThrough(DoctorService::class, DoctorSpeciality::class);
    }

    /**
     * Public URL of the uploaded profile photo, or null when there is none.
     */
    public function profilePhotoUrl(): ?string
    {
        return $this->profile_photo ? asset('storage/'.$this->profile_photo) : null;
    }

    /**
     * The profile photo, or a picture of the initials drawn inside the page
     * (no extra download) when there is no photo.
     */
    public function photoOrInitialsUrl(): string
    {
        if ($url = $this->profilePhotoUrl()) {
            return $url;
        }

        $initials = e(mb_strtoupper(mb_substr($this->first_name, 0, 1).mb_substr((string) $this->last_name, 0, 1)));

        return 'data:image/svg+xml,'.rawurlencode(
            '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><rect width="100" height="100" fill="#e0efff"/>'
            .'<text x="50" y="52" font-family="sans-serif" font-size="34" fill="#0E82FD" text-anchor="middle" dominant-baseline="middle">'.$initials.'</text></svg>'
        );
    }

    public function isPatient(): bool
    {
        return $this->role === UserRole::Patient;
    }

    public function isDoctor(): bool
    {
        return $this->role === UserRole::Doctor;
    }

    /**
     * Name of the dashboard route this user lands on after login.
     */
    public function dashboardRoute(): string
    {
        return $this->isDoctor() ? 'doctor.dashboard' : 'dashboard';
    }
}
