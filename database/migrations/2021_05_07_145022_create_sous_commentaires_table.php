<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSousCommentairesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sous_commentaires', function (Blueprint $table) {
            $table->id();
            $table->string('commentaire')->nullable();
            $table->unsignedBigInteger('commentaire_sejour_id');
            $table->foreign('commentaire_sejour_id')->references('id')->on('commentaire_sejours');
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
        Schema::dropIfExists('sous_commentaires');
    }
}
