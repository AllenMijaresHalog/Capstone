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
        Schema::create('payment_details', function (Blueprint $table) {
            $table->increments('id');
            $table->string('payment_method', 50);
            $table->string('number', 20);
            $table->string('image');
            $table->string('sender_name', 50)->nullable();
            $table->string('sender_num', 20)->nullable();
            $table->decimal('amount', 8, 2);
            $table->date('transaction_dt');
            $table->string('transaction_rn', 100);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payment_details');
    }
};
