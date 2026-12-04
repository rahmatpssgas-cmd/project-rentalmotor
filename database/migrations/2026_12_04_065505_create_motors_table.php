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
        Schema::create('motors', function (Blueprint $table) {
            $table->id();
            $table->string('nama_motor');
            $table->string('merk');
            $table->string('plat_nomor')->unique();
            $table->string('transmisi')->default('Matic');
            $table->unsignedInteger('cc');
            $table->unsignedInteger('harga_per_hari');
            $table->string('foto')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('status')->default('tersedia');
            $table->timestamps();

            $table->index('status');
            $table->index('transmisi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('motors');
    }
};
