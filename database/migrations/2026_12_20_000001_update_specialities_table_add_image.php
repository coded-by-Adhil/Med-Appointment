<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Bring an existing specialities table in line with
     * 2026_12_16_000001_create_specialities_table (name + image, no slug).
     *
     * That migration was edited after it had already run, so databases created
     * before the edit still have `slug` (NOT NULL) and no `image` column.
     * Every step checks first, so this is also safe on a fresh database.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('specialities', 'image')) {
            Schema::table('specialities', function (Blueprint $table) {
                $table->string('image')->nullable()->after('name');
            });
        }

        if (Schema::hasColumn('specialities', 'slug')) {
            Schema::table('specialities', function (Blueprint $table) {
                if (Schema::hasIndex('specialities', 'specialities_slug_unique')) {
                    $table->dropUnique('specialities_slug_unique');
                }
                $table->dropColumn('slug');
            });
        }

        // Match the validation (max:255) and keep names unique in the database too.
        Schema::table('specialities', function (Blueprint $table) {
            $table->string('name', 255)->change();
        });

        if (! Schema::hasIndex('specialities', 'specialities_name_unique')) {
            Schema::table('specialities', function (Blueprint $table) {
                $table->unique('name');
            });
        }
    }

    /**
     * Nothing to undo: the edited create migration already describes this
     * shape, and restoring `slug` would need values for every existing row.
     */
    public function down(): void
    {
        //
    }
};
