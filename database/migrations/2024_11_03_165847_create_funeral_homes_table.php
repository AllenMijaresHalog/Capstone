
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateFuneralHomesTable extends Migration
{
    public function up()
    {
        Schema::create('funeral_homes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('user_id');
            $table->string('name', 50)->nullable();
            $table->string('tagline', 255)->nullable();
            $table->string('location', 100)->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('email', 50)->nullable();
            $table->string('fb_link', 100)->nullable();
            $table->string('image')->nullable();
            $table->string('service_hours', 255)->nullable();
            $table->json('additional_images')->nullable();
            $table->timestamps();
            
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('funeral_homes');
    }
}
