<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tomb_niche_cares', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('care_type', ['Tomb Care', 'Niche Care'])->nullable();
            $table->text('description')->nullable();
            $table->text('price_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tomb_niche_cares');
    }
};
