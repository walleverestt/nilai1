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
        Schema::create('scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_siswa')->constrained('students')->onDelete('cascade');
            $table->foreignId('id_mapel')->constrained('subjects')->onDelete('cascade');
            $table->foreignId('id_guru')->constrained('teachers')->onDelete('cascade');
            $table->integer('nilai');
            $table->timestamps();

            $table->unique(['id_siswa', 'id_mapel', 'id_guru']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('scores');
    }
};
