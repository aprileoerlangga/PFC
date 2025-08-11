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
        Schema::create('pendaftaran_perlombaan', function (Blueprint $table) {
            $table->increments('id_pendaftaran_perlombaan');
            $table->unsignedBigInteger('id_perlombaan');
            $table->string('id_member');
            $table->integer('tipe')->nullable();
            $table->integer('jumlah_stik_pancing')->nullable();
            $table->integer('jumlah_kelompok')->nullable();
            $table->integer('status_pendaftaran')->nullable();
            $table->timestamp('tanggal_pendaftaran');
            $table->integer('no_pendaftaran')->nullable();
            $table->timestamps();
            $table->foreign('id_perlombaan')->references('id_perlombaan')->on('perlombaan')->onDelete('cascade');
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran_perlombaan');
    }
};
