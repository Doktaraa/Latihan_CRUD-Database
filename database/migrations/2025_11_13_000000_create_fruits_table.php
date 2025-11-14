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
        // Nama tabel diubah menjadi 'fruits'
        Schema::create('fruits', function (Blueprint $table) {
            $table->id();
            $table->string('nama_buah'); // <- Kolom diubah
            $table->string('foto')->nullable();
            $table->decimal('harga', 10, 2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fruits'); // <- Diubah ke 'fruits'
    }
};