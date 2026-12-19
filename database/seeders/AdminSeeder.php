<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Seed the admin account(s).
     *
     * Credentials can be set in .env (ADMIN_EMAIL, ADMIN_PASSWORD); the
     * defaults below are for local development only. Change the password
     * before using this anywhere else.
     *
     * Safe to run more than once: an existing admin with the same email is
     * updated instead of duplicated.
     *
     * Run: php artisan db:seed --class=AdminSeeder
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => env('ADMIN_EMAIL', 'admin@medappointment.test')],
            [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'phone' => env('ADMIN_PHONE'),
                'password' => env('ADMIN_PASSWORD', 'Admin@12345'), // hashed by the Admin model's cast
                'about' => 'Default system administrator.',
                'country' => 'India',
            ],
        );
    }
}
