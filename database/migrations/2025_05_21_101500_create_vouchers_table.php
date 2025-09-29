<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('voucher_code')->unique();
            $table->string('voucher_name');
            $table->decimal('discount', 8, 2); // Percentage discount
            $table->integer('points');
            $table->dateTime('usage_period'); // Start date
            $table->dateTime('max_period');   // End date
            $table->integer('usage_quota');
            $table->decimal('max_amount', 12, 2);
            $table->integer('used_count')->default(0); // Track how many times voucher has been used
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vouchers');
    }
};
