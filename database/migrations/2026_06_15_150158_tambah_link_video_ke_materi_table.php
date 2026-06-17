<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materi', function (Blueprint $table){
            $table->string('link_video', 255)->nullable()->after('deskripsi');
            $table->enum('tingkat_kelas', ['10', '11', '12'])->nullable()->after('link_video');
        });
    }

    public function down(): void
    {
        Schema::table('materi', function (Blueprint $table){
            $table->dropColumn(['link_video', 'tingkat_kelas']);
        });
    }
};
