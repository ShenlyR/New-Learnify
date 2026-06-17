<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mengerjakan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_siswa');
            $table->unsignedBigInteger('id_tryout');
            $table->integer('nilai')->nullable();
            $table->integer('ranking_tryout')->nullable();
            $table->primary(['id_siswa', 'id_tryout']);
            $table->timestamps();

            #foreign key 
            $table->foreign('id_siswa')->references('id_siswa')->on('siswa')->onDelete('cascade');
            $table->foreign('id_tryout')->references('id_tryout')->on('tryout')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mengerjakan');
    }
};
