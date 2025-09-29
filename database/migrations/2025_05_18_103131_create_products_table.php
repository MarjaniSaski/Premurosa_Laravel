<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('kd_produk')->nullable()->unique();

            $table->string('nama');
            $table->integer('poin');
            $table->text('detail');
            $table->text('foto');
            $table->enum('status', ['Belum Terjual', 'Terjual'])->default('Belum Terjual');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

