<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasis', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('kendaraan_id')
                  ->constrained('kendaraans')
                  ->cascadeOnDelete();

            $table->string('jenis_service', 150);
            $table->text('keluhan');

            $table->date('tanggal_reservasi');
            $table->time('jam_reservasi');

            $table->string('status')->default('menunggu');

            $table->text('catatan_admin')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasis');
    }
};