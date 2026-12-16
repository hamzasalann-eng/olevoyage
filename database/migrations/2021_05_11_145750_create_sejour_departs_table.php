<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSejourDepartsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sejour_departs', function (Blueprint $table) {
            $table->id();
            $table->string('lieux');
            $table->string('heurs');
            $table->unsignedBigInteger('sejour_id');
            $table->foreign('sejour_id')->references('id')->on('sejours');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sejour_departs');
    }
}
