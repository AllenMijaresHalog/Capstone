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
        Schema::create('rents', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('deceased_id');
            $table->unsignedInteger('user_id');
            $table->date('start_date')->nullable();
            $table->string('duration', 20);
            $table->date('end_date')->nullable();
            $table->enum('status', ['0', '1', '2', '3', '4'])->default('4');
            $table->enum('notif', ['0', '1', '2'])->default('0');
            $table->timestamps();

            $table->foreign('deceased_id')->references('id')->on('deceaseds')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rents');
    }
};
