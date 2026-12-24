<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('sejours', fn (Blueprint $table) => $table->unsignedInteger('acompte')->nullable());
        Schema::create('guides', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('titre');
            $table->string('resume', 500);
            $table->longText('contenu');
            $table->string('photo');
            $table->string('alt');
            $table->string('categorie');
            $table->string('auteur');
            $table->string('destination');
            $table->string('seo');
            $table->string('description');
            $table->json('offres');
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
        Schema::create('guide_aliases', function (Blueprint $table) {
            $table->string('slug')->primary();
            $table->foreignId('guide_id')->constrained()->cascadeOnDelete();
        });
        foreach (['Cvitavecchia'=>'Civitavecchia','Azrabidjan'=>'Azerbaïdjan','Kuala Lampur'=>'Kuala Lumpur'] as $old=>$new) {
            foreach (DB::table('villes')->where('nom','like',"%$old%")->get() as $ville) {
                DB::table('villes')->where('id',$ville->id)->update(['nom'=>str_ireplace($old,$new,$ville->nom)]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('guide_aliases');
        Schema::dropIfExists('guides');
        Schema::table('sejours', fn (Blueprint $table) => $table->dropColumn('acompte'));
    }
};
