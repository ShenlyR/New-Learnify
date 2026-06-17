<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
            Schema::create('siswa', function (Blueprint $table) {
                $table->id('id_siswa');
                $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
                $table->unsignedBigInteger('id_orangtua')->nullable();
                $table->unsignedBigInteger('id_kelas')->nullable();
                $table->string('nama_siswa', 100);
                $table->char('jenis_kelamin', 10)->nullable();
                $table->date('tanggal_lahir')->nullable();
                $table->longText('alamat')->nullable();
                $table->string('no_hp', 12)->nullable();
                $table->string('email', 60)->nullable();
                $table->string('asal_sekolah', 50)->nullable();
                $table->timestamps();

                #foreign key 
                $table->foreign('id_orangtua')->references('id_orangtua')->on('orangtua')->onDelete('cascade');
                $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('cascade');
            });
        }

    public function down(): void
    {
        Schema::dropIfExists('siswa');
    }
};
