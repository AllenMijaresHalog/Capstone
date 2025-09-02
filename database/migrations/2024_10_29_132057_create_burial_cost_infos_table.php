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
        Schema::create('BurialCostInfo', function (Blueprint $table) {
            $table->increments('id');
            $table->tinyInteger('cash_discount');
            $table->tinyInteger('reserve_fee');
            $table->tinyInteger('downpayment');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('BurialCostInfo');
    }
};
