<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Services a doctor offers under one of their specialities, with a price
     * (e.g. "General Checkup" under Cardiology for 450.00).
     * Linked to the doctor through doctor_specialities.user_id.
     * Ids are kept when a doctor edits a service, so appointments can point at them.
     */
    public function up(): void
    {
        Schema::create('doctor_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_speciality_id')->comment('The doctor\'s speciality this service is under (doctor_specialities.id)')
                ->constrained('doctor_specialities')->cascadeOnDelete();
            $table->string('name', 150)->comment('Service name, e.g. General Checkup');
            $table->decimal('price', 10, 2)->comment('Price the patient pays for this service');
            $table->string('about', 255)->nullable()->comment('Short description shown to patients');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_services');
    }
};
