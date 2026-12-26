<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Work experience of a doctor ("Profile Settings > Experience").
     * A doctor can have many, each linked to the doctor's users.id.
     * "Year of Experience" is not stored: it is worked out from start_date and end_date.
     */
    public function up(): void
    {
        Schema::create('doctor_experiences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->string('hospital_logo')->nullable();
            $table->string('title', 150)->nullable()->comment('Job title, e.g. Consultant Cardiologist');
            $table->string('hospital', 150);
            $table->string('location', 150);
            $table->unsignedTinyInteger('employment_type')->default(1)
                ->comment('1 = Full Time, 2 = Part Time');
            $table->text('job_description');
            $table->date('start_date');
            $table->date('end_date')->nullable()->comment('Null while the doctor still works here');
            $table->boolean('is_current')->default(false)->comment('1 = currently working here');
            $table->timestamps();

            $table->index(['user_id', 'start_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_experiences');
    }
};
