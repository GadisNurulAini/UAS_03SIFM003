<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('wisata', function (Blueprint $table) {
            $table->id('id_wisata');
            $table->string('gambar')->nullable();
            $table->string('nama_wisata');
            $table->string('lokasi');
            $table->unsignedInteger('harga_tiket')->default(0);
            $table->string('jam_operasional', 100);
            $table->text('deskripsi')->nullable(); // kolom tambahan (opsional)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('wisata');
    }
};