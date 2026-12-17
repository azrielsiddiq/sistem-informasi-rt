<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('iurans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('bulan', 20);
            $table->unsignedTinyInteger('bulan_angka');
            $table->unsignedSmallInteger('tahun');
            $table->unsignedBigInteger('total_dana');
            $table->unsignedInteger('nominal_per_kk')->default(25000);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('iurans');
    }
};
