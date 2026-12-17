<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('informasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('kategori', 50);
            $table->string('judul');
            $table->date('tanggal');
            $table->string('waktu', 20)->nullable();
            $table->text('isi');
            $table->string('hari_tanggal_kegiatan')->nullable();
            $table->string('waktu_kegiatan')->nullable();
            $table->string('tempat_kegiatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('informasis');
    }
};
