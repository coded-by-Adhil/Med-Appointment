<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Languages a doctor speaks ("Known Languages" on Profile Settings).
     * One row per language, linked to the doctor's users.id.
     */
    public function up(): void
    {
        Schema::create('doctor_languages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->comment('Doctor (users.id, role 2)')
                ->constrained('users')->cascadeOnDelete();
            $table->string('language', 50);
            $table->timestamps();

            $table->unique(['user_id', 'language']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_languages');
    }
};
