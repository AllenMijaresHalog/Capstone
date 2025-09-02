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
        Schema::create('BurialCosts', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('BurialSpace_id');
            $table->string('row_place', 50);
            $table->decimal('amount', 10, 2);
            $table->timestamps();

            $table->foreign('BurialSpace_id')->references('id')->on('burial_spaces')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('BurialCosts');
    }
};
