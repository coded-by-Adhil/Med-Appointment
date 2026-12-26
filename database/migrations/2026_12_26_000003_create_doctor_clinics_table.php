<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Clinics where a doctor sees patients ("Profile Settings > Clinics").
     * A doctor can have many, each linked to the doctor's users.id.
     * Gallery photos of a clinic are in doctor_clinic_images.
     */
    public function up(): void
    {
        Schema::create('doctor_clinics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->string('logo')->nullable();
            $table->string('name', 150)->comment('Clinic name');
            $table->string('location', 150)->comment('Area or city, e.g. Kakkanad, Kochi');
            $table->string('address', 255)->comment('Full street address shown to patients');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_clinics');
    }
};
