<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Professional memberships of a doctor ("Memberships" on Profile Settings).
     * A doctor can have many, each linked to the doctor's users.id.
     */
    public function up(): void
    {
        Schema::create('doctor_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->string('title', 150);
            $table->string('about', 500)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_memberships');
    }
};
