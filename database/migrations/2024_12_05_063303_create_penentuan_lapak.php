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
        Schema::create('penentuan_lapak', function (Blueprint $table) {
            $table->increments('id_penentuan_lapak');
            $table->unsignedBigInteger('id_pendaftaran_perlombaan');
            $table->integer('no_lapak')->nullable();
            $table->integer('no_kelompok')->nullable();
            $table->timestamp('tanggal_undian')->nullable();
            $table->integer('status_lapak')->nullable();
            $table->timestamps();
            $table->foreign('id_pendaftaran_perlombaan')->references('id_pendaftaran_perlombaan')->on('pendaftaran_perlombaan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penentuan_lapak');
    }
};
