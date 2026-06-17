<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table){
            $table->string('foto', 255)->nullable()->after('tingkat_kelas');
        });

        Schema::table('mentor', function (Blueprint $table){
            $table->string('foto', 255)->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table){
            $table->dropColumn('foto');
        });

        Schema::table('mentor', function (Blueprint $table){
            $table->dropColumn('foto');
        });
    }
};
