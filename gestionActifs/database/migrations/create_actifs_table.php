<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('actifs', function (Blueprint $table) {
            $table->id();
            $table->string('libelle');
            $table->string('fabricant');
            $table->string('modele');
            $table->integer('qte');
            $table->integer('prix');
            $table->string('etat');
            $table->string('fournisseur');
            $table->unsignedBigInteger('id_categorie');
            
            $table->foreign('id_categorie')->references('id')->on('categories')->onDelete('cascade')->onUpdate('cascade');
    
            $table->timestamps();
        });
    }
    


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('actifs');
    }
};
