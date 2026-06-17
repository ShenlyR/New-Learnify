<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('materi', function (Blueprint $table) {
            $table->id('id_materi');
            $table->unsignedBigInteger('id_mentor');
            $table->string('judul_materi', 100);
            $table->string('mata_pelajaran', 100);
            $table->longText('deskripsi');
            $table->date('tanggal_upload');
            $table->timestamps();

            #foreign key
            $table->foreign('id_mentor')->references('id_mentor')->on('mentor')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('materi');
    }
};
