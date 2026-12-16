<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * One users table for both roles: shared columns, then patient-only and
     * doctor-only columns (nullable for the other role).
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['patient', 'doctor'])->default('patient')->after('id')->index();

            // Shared (both roles)
            $table->string('first_name', 100)->nullable()->after('role');
            $table->string('last_name', 100)->nullable()->after('first_name');
            $table->string('phone', 20)->nullable()->unique()->after('email');
            $table->string('profile_photo')->nullable()->after('password');

            // Patient-only
            $table->date('date_of_birth')->nullable()->after('profile_photo');
            $table->enum('blood_group', ['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'])->nullable()->after('date_of_birth');
            $table->string('address')->nullable()->after('blood_group');
            $table->string('city', 100)->nullable()->after('address');
            $table->string('state', 100)->nullable()->after('city');
            $table->string('country', 100)->nullable()->after('state');
            $table->string('pincode', 10)->nullable()->after('country');

            // Doctor-only
            $table->string('display_name', 150)->nullable()->after('pincode');
            $table->string('designation')->nullable()->after('display_name');
            $table->foreignId('speciality_id')->nullable()->after('designation')
                ->constrained('specialities')->nullOnDelete();
            $table->boolean('is_available')->default(true)->after('speciality_id');
        });

        // Move existing "name" into first_name / last_name (split on the first space).
        DB::table('users')->orderBy('id')->each(function (object $user): void {
            $parts = explode(' ', trim((string) $user->name), 2);

            DB::table('users')->where('id', $user->id)->update([
                'first_name' => $parts[0] !== '' ? $parts[0] : 'User',
                'last_name' => $parts[1] ?? null,
            ]);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->string('first_name', 100)->nullable(false)->change();
            $table->dropColumn('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->default('')->after('id');
        });

        DB::table('users')->update([
            'name' => DB::raw("TRIM(CONCAT(first_name, ' ', COALESCE(last_name, '')))"),
        ]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('speciality_id');
            $table->dropUnique(['phone']);
            $table->dropIndex(['role']);
            $table->dropColumn([
                'role', 'first_name', 'last_name', 'phone', 'profile_photo',
                'date_of_birth', 'blood_group', 'address', 'city', 'state', 'country', 'pincode',
                'display_name', 'designation', 'is_available',
            ]);
        });
    }
};
