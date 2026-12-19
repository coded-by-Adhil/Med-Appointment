<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const COMMENT = 'User role: 1 = patient, 2 = doctor. Admins are stored in the admins table.';

    /**
     * Change users.role from the text enum ('patient', 'doctor') to an integer
     * (1 = patient, 2 = doctor), keeping every existing user's role.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedTinyInteger('role_code')->default(1)->after('id')->comment(self::COMMENT);
        });

        DB::table('users')->where('role', 'patient')->update(['role_code' => 1]);
        DB::table('users')->where('role', 'doctor')->update(['role_code' => 2]);

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_code', 'role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });

        // Reject any value other than 1 or 2 at the database level too.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN (1, 2))');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'], true)) {
            DB::statement('ALTER TABLE users DROP CONSTRAINT users_role_check');
        }

        Schema::table('users', function (Blueprint $table) {
            $table->enum('role_name', ['patient', 'doctor'])->default('patient')->after('id');
        });

        DB::table('users')->where('role', 1)->update(['role_name' => 'patient']);
        DB::table('users')->where('role', 2)->update(['role_name' => 'doctor']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropColumn('role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->renameColumn('role_name', 'role');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->index('role');
        });
    }
};
