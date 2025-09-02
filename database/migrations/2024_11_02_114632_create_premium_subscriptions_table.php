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
        Schema::create('premium_subscriptions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->enum('status', ['subscribed', 'expired'])->default('subscribed');
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->string('duration', 20)->nullable();
            $table->string('location', 100)->nullable(); 
            $table->string('email', 50)->nullable(); 
            $table->string('phone_number', 20)->nullable(); 
            $table->decimal('amount', 7, 2)->nullable();
            $table->date('payment_date')->nullable(); 
            $table->string('reciever_name', 50)->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('premium_subscriptions');
    }
};
