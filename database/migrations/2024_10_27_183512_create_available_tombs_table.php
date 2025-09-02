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
        Schema::create('available_tombs', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('tomb_space', ['T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'P1', 'P2', 'P3', 'P4', 'P5']);
            $table->enum('row_number', ['1', '2', '3', '4']);
            $table->tinyInteger('col_number');
            $table->enum('status', ['Occupied', 'Available']); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('available_tombs');
    }
};
