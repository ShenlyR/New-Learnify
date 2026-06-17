<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->unsignedBigInteger('id_orangtua');
            $table->date('tanggal_bayar')->nullable();
            $table->decimal('jumlah_bayar', 10, 3);
            $table->string('metode_pembayaran', 20)->nullable();
            $table->string('status_pembayaran')->default('pending');
            $table->timestamps();

            #foreign key
            $table->foreign('id_orangtua')->references('id_orangtua')->on('orangtua')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
