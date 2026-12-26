<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Education of a doctor ("Profile Settings > Education").
     * A doctor can have many, each linked to the doctor's users.id.
     * "No of Years" is not stored: it is worked out from start_date and end_date.
     */
    public function up(): void
    {
        Schema::create('doctor_educations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->string('institution_logo')->nullable();
            $table->string('institution', 150)->comment('Name of the institution, e.g. Government Medical College');
            $table->string('course', 150)->comment('Degree or course, e.g. MBBS, MD General Medicine');
            $table->date('start_date');
            $table->date('end_date')->comment('Completion date (may be in the future while still studying)');
            $table->text('description');
            $table->timestamps();

            $table->index(['user_id', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_educations');
    }
};
