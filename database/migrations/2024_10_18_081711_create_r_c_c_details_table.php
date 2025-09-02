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
        Schema::create('rcc_details', function (Blueprint $table) {
            $table->increments('id');
            $table->string('rcc_image')->nullable();  
            $table->string('legend_image')->nullable();   
            $table->string('tel_number', 20)->nullable();    
            $table->string('rcc_email', 50)->nullable();    
            $table->string('cemetery_hours', 30)->nullable();  
            $table->string('office_hours', 30)->nullable();   
            $table->string('office_break', 30)->nullable();  
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rcc_details');
    }
};
