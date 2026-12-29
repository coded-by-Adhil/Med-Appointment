<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Appointments booked by patients. Names, address and prices are copied in,
     * so old bookings and invoices stay correct when a doctor edits the profile.
     */
    public function up(): void
    {
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->comment('users.id, role 1')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->comment('users.id, role 2')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_clinic_id')->nullable()->constrained('doctor_clinics')->nullOnDelete();
            $table->string('speciality_name');
            $table->json('services')->comment('[{id, name, price}] as booked');
            $table->unsignedTinyInteger('appointment_type')->comment('1 = Clinic, 2 = Video Call, 3 = Audio Call');
            $table->string('clinic_name', 150)->nullable();
            $table->string('clinic_address', 255)->nullable();
            $table->date('appointment_date');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('first_name', 100);
            $table->string('last_name', 100)->nullable();
            $table->string('phone', 20);
            $table->string('email');
            $table->string('symptoms', 255)->nullable();
            $table->text('reason');
            $table->string('attachment')->nullable()->comment('Path on the private disk');
            $table->decimal('total_amount', 10, 2);
            $table->unsignedTinyInteger('status')->default(1)->comment('1 = Pending, 2 = Confirmed, 3 = Completed, 4 = Cancelled');
            // Stops two bookings of one slot. Emptied when cancelled, which frees the slot.
            $table->string('slot_key', 60)->nullable()->unique();
            $table->timestamps();

            $table->index(['doctor_id', 'appointment_date']);
            $table->index(['patient_id', 'appointment_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
