<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tryout', function (Blueprint $table) {
            $table->id('id_tryout');
            $table->string('nama_tryout', 50);
            $table->timestamp('tanggal_tryout')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tryout');
    }
};
