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
    Schema::create('employes', function (Blueprint $table) {
        $table->id();
        $table->string('nom');
        $table->string('prenom');
        $table->string('email');
        $table->integer('tel');
        $table->string('adresse');
        $table->string('password');
        $table->unsignedBigInteger('id_local');

        $table->foreign('id_local')->references('id')->on('locals')->onDelete('cascade')->onUpdate('cascade');
        $table->timestamps();
    });

}



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employes');
    }
};
