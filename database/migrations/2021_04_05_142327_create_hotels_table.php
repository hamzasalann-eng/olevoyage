<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateHotelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('hotels', function (Blueprint $table) {
            $table->id();
            // -------------------info
            $table->string('nom')->nullable()->unique();
            $table->text('contenu')->nullable();
            $table->string('video')->nullable();
            $table->string('bannerimage')->nullable();
            $table->integer('classement')->nullable();
            $table->double('prix')->default(0);
            $table->string('description',1000)->nullable();
            $table->string('par')->default('personne');
            //----------------------localisation
            $table->unsignedBigInteger('pays_id');
            $table->foreign('pays_id')->references('id')->on('pays');
            $table->unsignedBigInteger('ville_id');
            $table->foreign('ville_id')->references('id')->on('villes');
            $table->string('adresse')->nullable();
            $table->string('maplat')->nullable();
            $table->string('maplng')->nullable();
            //------------------------médias
            $table->string('telephone')->nullable();
            $table->string('facbook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('gmail')->nullable();
            //-------------------------options
            $table->boolean('boit')->default(0);
            $table->boolean('piscine')->default(0);
            $table->boolean('jardin')->default(0);
            $table->boolean('salesport')->default(0);
            $table->boolean('wifi')->default(0);
            $table->string('statut')->default('public');
          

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
        Schema::dropIfExists('hotels');
    }
}
