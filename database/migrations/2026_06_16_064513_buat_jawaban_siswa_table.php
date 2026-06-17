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
    Schema::create('jawaban_siswa', function (Blueprint $table) {
        $table->id();
        $table->unsignedBigInteger('id_siswa');
        $table->unsignedBigInteger('id_soal');
        $table->enum('jawaban', ['a', 'b', 'c', 'd']);
        $table->timestamps();

        $table->unique(['id_siswa', 'id_soal']);
        $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
        $table->foreign('id_soal')->references('id_soal')->on('soal')->onDelete('cascade');
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
