<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mentor', function (Blueprint $table) {
            $table->id('id_mentor');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_mentor', 100);
            $table->string('jenis_kelamin', 10)->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->longText('alamat')->nullable();
            $table->string('mata_pelajaran', 100)->nullable();
            $table->string('no_hp', 12)->nullable();
            $table->string('email', 60);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mentor');
    }
};
