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
        Schema::create('strike_list', function (Blueprint $table) {
            $table->increments('id_strike_list');
            $table->unsignedBigInteger('id_penentuan_lapak');
            $table->unsignedBigInteger('id_perlombaan');
            $table->string('id_member');
            $table->integer('berat')->nullable();
            $table->timestamp('tanggal_waktu_input')->nullable();
            $table->integer('perangkingan')->nullable();
            $table->timestamps();
            $table->foreign('id_penentuan_lapak')->references('id_penentuan_lapak')->on('penentuan_lapak')->onDelete('cascade');
            $table->foreign('id_member')->references('id_member')->on('member')->onDelete('cascade');
            $table->foreign('id_perlombaan')->references('id_perlombaan')->on('perlombaan')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('strike_list');
    }
};
