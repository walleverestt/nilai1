<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Migration intentionally preserved for history.
        // The students table is already created with tempat_lahir, tanggal_lahir, and foto.
        // No additional changes are required here.
        return;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            if (Schema::hasColumn('students', 'foto')) {
                $table->dropColumn('foto');
            }
            if (Schema::hasColumn('students', 'tanggal_lahir')) {
                $table->dropColumn('tanggal_lahir');
            }
            if (Schema::hasColumn('students', 'tempat_lahir')) {
                $table->dropColumn('tempat_lahir');
            }
        });
    }
};
