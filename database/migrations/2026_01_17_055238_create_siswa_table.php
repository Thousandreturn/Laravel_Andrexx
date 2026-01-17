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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id();
            $table->string('nisn')->unique(); // NISN dengan nilai unik
            $table->string('nama_siswa'); // Nama siswa
            $table->enum('jenis_kelamin', ['L', 'P']); // Jenis kelamin: L untuk Laki-laki, P untuk Perempuan
            $table->foreignId('kelas_id')->constrained('kelas')->onDelete('cascade'); // Foreign key ke tabel kelas
            $table->timestamps();
            
            // Optional: Tambah index untuk kolom yang sering dicari
            $table->index('nama_siswa');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};