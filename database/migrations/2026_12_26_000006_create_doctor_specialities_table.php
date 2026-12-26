<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Specialities a doctor offers ("Specialties & Services" page).
     * One row per doctor and speciality; the services the doctor offers
     * under it are in doctor_services.
     */
    public function up(): void
    {
        Schema::create('doctor_specialities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->foreignId('speciality_id')->comment('Speciality from the admin list (specialities.id); removed with it')
                ->constrained('specialities')->cascadeOnDelete();
            $table->timestamps();

            // A doctor lists each speciality once.
            $table->unique(['user_id', 'speciality_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_specialities');
    }
};
