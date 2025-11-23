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
        Schema::create('pemeriksaan_lansias', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lansia_id')->constrained('lansias')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Kader yang input
            $table->date('tgl_pemeriksaan');
            $table->float('berat_badan');
            $table->integer('tensi_sistolik')->nullable(); // 120
            $table->integer('tensi_diastolik')->nullable(); // 80
            $table->float('gula_darah')->nullable();
            $table->float('kolesterol')->nullable();
            $table->float('asam_urat')->nullable();
            $table->text('keluhan')->nullable();
            $table->text('obat_diberikan')->nullable();
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_lansias');
    }
};
