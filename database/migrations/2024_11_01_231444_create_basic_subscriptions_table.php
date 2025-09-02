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
        Schema::create('basic_subscriptions', function (Blueprint $table) {
            $table->increments('id');
            $table->string('funeral_name', 50);
            $table->enum('status', ['subscribed', 'expired'])->default('subscribed');
            $table->date('start_date');
            $table->date('end_date');
            $table->string('duration', 20);
            $table->string('image')->nullable();
            $table->string('location', 100); 
            $table->string('email', 50); 
            $table->string('phone_number', 20);
            $table->string('fb_page', 100)->nullable(); 
            $table->decimal('amount', 7, 2)->nullable();
            $table->date('payment_date')->nullable();
            $table->string('reciever_name', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('basic_subscriptions');
    }
};
