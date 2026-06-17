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
         Schema::create('soal', function (Blueprint $table) {
        $table->id('id_soal');
        $table->unsignedBigInteger('id_tryout');
        $table->text('pertanyaan');
        $table->string('opsi_a', 255);
        $table->string('opsi_b', 255);
        $table->string('opsi_c', 255);
        $table->string('opsi_d', 255);
        $table->enum('jawaban_benar', ['a', 'b', 'c', 'd']);
        $table->timestamps();

        $table->foreign('id_tryout')->references('id_tryout')->on('tryout')->onDelete('cascade');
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
