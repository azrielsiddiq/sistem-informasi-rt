<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jadwal_rondas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('hari', 20);
            $table->date('tanggal')->nullable();
            $table->string('regu', 50)->nullable();
            $table->string('wilayah', 50)->default('RT 01');
            $table->string('waktu', 50)->default('22.00 - 04.00');
            $table->text('anggota');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jadwal_rondas');
    }
};
