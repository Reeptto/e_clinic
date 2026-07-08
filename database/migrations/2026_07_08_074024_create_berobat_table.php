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
        Schema::create('berobat', function (Blueprint $table) {
            $table->id();
            $table->string('no_transaksi')->unique();
            $table->foreignId('pasien_id')->constrained('id')->on('pasien')->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained('id')->on('dokter')->onDelete('cascade');
            $table->text('keluhan');
            $table->date('tanggal_berobat');
            $table->integer('biaya_admin')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berobat');
    }
};
