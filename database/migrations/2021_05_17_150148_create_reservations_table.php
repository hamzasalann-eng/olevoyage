<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
              $table->unsignedBigInteger('user_id');
              $table->string('code')->nullable();
            $table->foreign('user_id')->references('id')->on('users');
            $table->unsignedBigInteger('sejour_id');
            $table->foreign('sejour_id')->references('id')->on('sejours');
            $table->unsignedBigInteger('sejourdate_id');
            $table->foreign('sejourdate_id')->references('id')->on('sejourdates');
            $table->string('lieuxdepart')->nullable();
            $table->integer('nb_adulte')->nullable();
            $table->integer('nb_enfant')->nullable();
            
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
        Schema::dropIfExists('reservations');
    }
}
