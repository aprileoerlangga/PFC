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
        Schema::create('perlombaan', function (Blueprint $table) {
            $table->increments('id_perlombaan');
            $table->string('id_petugas_pfc');
            $table->unsignedBigInteger('id_jenis_lomba');
            $table->string('nama_perlombaan')->nullable();
            $table->string('deskripsi')->nullable();
            $table->integer('status_live')->nullable();
            $table->integer('status_publish')->nullable();
            $table->timestamp('tanggal_mulai')->nullable();
            $table->timestamp('start_at')->nullable();
            $table->timestamp('end_at')->nullable();
            $table->string('file_images')->nullable();
            $table->timestamps();
            $table->foreign('id_petugas_pfc')->references('id_member')->on('member')->onDelete('cascade');
            $table->foreign('id_jenis_lomba')->references('id_jenis_lomba')->on('jenis_lomba')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perlombaan');
    }
};
