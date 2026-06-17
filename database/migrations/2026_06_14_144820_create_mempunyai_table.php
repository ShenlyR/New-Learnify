<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mempunyai', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_tryout');
            $table->primary(['id_kelas', 'id_tryout']);

            #foreign key
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
            $table->foreign('id_tryout')->references('id_tryout')->on('tryout')->onDelete('cascade');
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('mempunyai');
    }
};
