<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orangtua', function (Blueprint $table) {
            $table->id('id_orangtua');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_orangtua', 100);
            $table->longText('alamat')->nullable();
            $table->string('no_hp', 12)->nullable();
            $table->string('email', 60)->nullable();
            $table->timestamps();
        });
    }
    
    public function down(): void
    {
        Schema::dropIfExists('orangtua');
    }
};
