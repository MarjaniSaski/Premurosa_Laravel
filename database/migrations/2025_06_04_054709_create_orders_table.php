<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->json('foto'); // Untuk menyimpan path foto (array)
            $table->string('jenis_barang'); // Atasan, Bawahan, Gaun
            $table->string('jenis_bahan');
            $table->text('details');
            $table->string('nama_lengkap');
            $table->text('alamat_lengkap');
            $table->date('tanggal_penjemputan');
            $table->integer('berat_kg');
            $table->string('status')->default('menunggu');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};