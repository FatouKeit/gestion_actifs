<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('affectations', function (Blueprint $table) {
        $table->id();
        $table->date('date_retour');
        $table->unsignedBigInteger('id_actif');
        $table->unsignedBigInteger('id_employe');

        $table->foreign('id_actif')->references('id')->on('actifs')->onDelete('cascade')->onUpdate('cascade');
        $table->foreign('id_employe')->references('id')->on('employes')->onDelete('cascade')->onUpdate('cascade');
        
        $table->timestamps();
    });
}

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('affectations');
    }
};
