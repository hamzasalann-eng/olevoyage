<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationHotelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservation_hotels', function (Blueprint $table) {
             $table->id();
             $table->string('code')->nullable();
             $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('hotel_id');
            $table->foreign('hotel_id')->references('id')->on('hotels');
            $table->date('datedebut')->nullable();
            $table->date('datefin')->nullable();
            
            $table->integer('nb_adulte')->nullable();
            $table->integer('nb_enfant')->nullable();
            $table->integer('nb_chamber')->nullable();
            $table->double('Avance')->default(0);
            $table->double('Totale')->nullable();
             $table->string('statut')->default('En traitement');
            $table->string('Payments')->nullable();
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
        Schema::dropIfExists('reservation_hotels');
    }
}
