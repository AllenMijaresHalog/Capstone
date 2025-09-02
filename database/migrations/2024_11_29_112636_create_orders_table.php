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
        Schema::create('orders', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('deceased_id');
            $table->unsignedInteger('flower_id')->nullable();
            $table->unsignedInteger('payment_id');
            $table->enum('status', ['Pending', 'Cancelled', 'Completed', 'In Progress'])->default('Pending');
            $table->string('contact_num', 20);
            $table->tinyInteger('quantity')->nullable();
            $table->decimal('delivery_fee', 6, 2)->nullable();
            $table->decimal('total_fee', 10, 2);
            $table->string('note', 255)->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('deceased_id')->references('id')->on('deceaseds')->onDelete('cascade');
            $table->foreign('flower_id')->references('id')->on('flowers')->onDelete('cascade');
            $table->foreign('payment_id')->references('id')->on('payment_details')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
