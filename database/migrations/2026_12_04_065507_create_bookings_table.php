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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('motor_id')->constrained()->restrictOnDelete();
            $table->string('nama_penyewa');
            $table->string('no_wa');
            $table->text('alamat');
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('durasi_hari');
            $table->boolean('opsi_antar')->default(false);
            $table->unsignedInteger('biaya_antar')->default(0);
            $table->unsignedInteger('total_harga');
            $table->string('foto_ktp');
            $table->string('foto_sim');
            $table->string('metode_pembayaran')->default('Transfer');
            $table->string('status_booking')->default('pending');
            $table->unsignedInteger('denda_keterlambatan')->default(0);
            $table->timestamps();

            $table->index('status_booking');
            $table->index('tanggal_mulai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
