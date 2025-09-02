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
        Schema::create('deceased_family_user', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->unsignedInteger('deceased_id');
            $table->enum('relationship', ['Parent', 'Child', 'Grandparent', 'Grandchild', 'Sibling', 'Aunt/Uncle', 'Niece/Nephew', 'Spouse/Partner']);

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('deceased_id')->references('id')->on('deceaseds')->onDelete('cascade');
            $table->timestamps();
    });

}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deceased_family_user');
    }
};
