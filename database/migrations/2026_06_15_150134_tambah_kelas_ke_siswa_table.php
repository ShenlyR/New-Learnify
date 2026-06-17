<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('siswa', function (Blueprint $table){
            $table->enum('tingkat_kelas', ['10', '11', '12'])->nullable()->after('asal_sekolah');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table){
            $table->dropColumn('tingkat_kelas');
        });
    }
};
