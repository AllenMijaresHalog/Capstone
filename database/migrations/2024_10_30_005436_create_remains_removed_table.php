<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemainsRemovedTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('remains_removed', function (Blueprint $table) {
            $table->increments('id');
            $table->string('first_dname', 50);
            $table->string('middle_dname', 50);
            $table->string('last_dname', 50);
            $table->date('birth_date');
            $table->date('deceased_date');
            $table->date('date_removed');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::dropIfExists('remains_removed');
    }
}