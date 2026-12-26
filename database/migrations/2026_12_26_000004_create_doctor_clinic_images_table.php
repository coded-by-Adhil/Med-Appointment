<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Gallery photos of a doctor's clinic. Deleted with the clinic.
     */
    public function up(): void
    {
        Schema::create('doctor_clinic_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_clinic_id')->comment('Clinic (doctor_clinics.id)')
                ->constrained('doctor_clinics')->cascadeOnDelete();
            $table->string('image')->comment('Path on the public disk');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_clinic_images');
    }
};
