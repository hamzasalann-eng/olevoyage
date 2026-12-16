<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSejoursTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sejours', function (Blueprint $table) {
            $table->id();
            $table->string('titre')->nullable()->unique();
            $table->text('contenu')->nullable();
            $table->string('description',1000)->nullable();
            $table->string('video')->nullable();
            $table->unsignedBigInteger('categorie_id');
            $table->foreign('categorie_id')->references('id')->on('categories');
            $table->integer('minperssone')->default(1);
            $table->integer('maxperssone')->default(1);
            $table->string('bannerimage')->nullable();
            $table->boolean('parcart')->default(0);
            $table->boolean('paravion')->default(0);
            $table->boolean('parbateau')->default(0);
            $table->unsignedBigInteger('pays_id');
            $table->foreign('pays_id')->references('id')->on('pays');
            $table->unsignedBigInteger('ville_id');
            $table->foreign('ville_id')->references('id')->on('villes');
            $table->double('prix')->nullable();
            $table->double('promosion')->nullable();
            $table->integer('jour')->default(0);
            $table->integer('nuit')->default(0);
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
        Schema::dropIfExists('sejours');
    }
}
