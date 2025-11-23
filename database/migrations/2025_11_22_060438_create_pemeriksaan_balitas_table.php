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
        Schema::create('pemeriksaan_balitas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balitas')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users'); // Kader yang input
            $table->date('tgl_pemeriksaan');
            $table->float('berat_badan'); // kg
            $table->float('tinggi_badan'); // cm
            $table->float('lingkar_kepala')->nullable(); // cm
            $table->string('status_gizi')->nullable(); // Baik, Kurang, Stunting (Bisa auto calc nanti)
            $table->text('vitamin')->nullable();
            $table->text('imunisasi')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaan_balitas');
    }
};
