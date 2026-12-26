<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Weekly working hours of a doctor ("Profile Settings > Business Hours").
     * One row per doctor per day of the week (at most 7), linked to the doctor's users.id.
     * Appointments can only be booked on open days, between start_time and end_time.
     */
    public function up(): void
    {
        Schema::create('doctor_business_hours', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('day_of_week')
                ->comment('1 = Monday, 2 = Tuesday, 3 = Wednesday, 4 = Thursday, 5 = Friday, 6 = Saturday, 7 = Sunday');
            $table->boolean('is_open')->default(false)->comment('1 = the doctor works this day, 0 = closed');
            $table->time('start_time')->nullable()->comment('Opening time; null when closed');
            $table->time('end_time')->nullable()->comment('Closing time; null when closed');
            $table->timestamps();

            $table->unique(['user_id', 'day_of_week']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_business_hours');
    }
};
