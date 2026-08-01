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
        Schema::create('berita_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->string('judul_berita');
            $table->string('slug')->unique();
            $table->string('gambar_cover')->nullable();
            $table->longText('konten');
            $table->date('tanggal_kegiatan');
            $table->enum('status', ['Draft', 'Published'])->default('Draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berita_kegiatans');
    }
};
