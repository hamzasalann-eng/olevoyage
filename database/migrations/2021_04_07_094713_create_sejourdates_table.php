<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSejourdatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sejourdates', function (Blueprint $table) {
            $table->id();
            $table->date('dateDebut')->nullable();
            $table->date('dateFin')->nullable();
            $table->String('formule',1000)->nullable();
            $table->String('par')->nullable();
            $table->String('prix')->nullable();
            $table->unsignedBigInteger('sejour_id');
            $table->foreign('sejour_id')->references('id')->on('sejours');
            $table->boolean('statut')->default(1);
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
        Schema::dropIfExists('sejourdates');
    }
}
