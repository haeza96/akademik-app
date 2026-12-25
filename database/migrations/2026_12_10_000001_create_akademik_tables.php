<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_studis', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->nullable();
            $table->string('nama', 100)->unique();
            $table->timestamps();
        });

        Schema::create('mahasiswas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_studi_id')->nullable()->constrained('program_studis')->nullOnDelete();
            $table->string('nim', 20)->unique();
            $table->string('nama', 100);
            $table->string('email', 255)->unique();
            $table->string('telepon', 30);
            $table->string('prodi', 100);
            $table->unsignedTinyInteger('semester')->default(1);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });

        Schema::create('krs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->cascadeOnDelete();
            $table->string('kode_mk', 20);
            $table->string('nama_mk', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('krs');
        Schema::dropIfExists('mahasiswas');
        Schema::dropIfExists('program_studis');
    }
};
