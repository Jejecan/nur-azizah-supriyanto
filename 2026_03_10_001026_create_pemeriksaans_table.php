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
        Schema::create('pemeriksaans', function (Blueprint $table) {
    $table->id();
    $table->foreignId('lansia_id')->constrained()->onDelete('cascade');
    $table->float('berat_badan');
    $table->float('tinggi_badan');
    $table->string('tekanan_darah');
    $table->integer('gula_darah');
    $table->text('keluhan')->nullable();
    $table->text('saran')->nullable();
    $table->date('tanggal_periksa');
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemeriksaans');
    }
};
