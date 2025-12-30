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
        Schema::create('proyeks', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_proyek');
            $table->string('nama_proyek');
            $table->string('lokasi_proyek');
            $table->string('pelaksana_proyek');
            $table->integer('anggaran_proyek');
            $table->date('tgl_mulai_proyek');
            $table->date('tgl_selesai_proyek');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('proyeks');
    }
};
