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
        Schema::create('installations', function (Blueprint $table) {
            $table->id();
            $table->date('date_instale');
            $table->date('date_desinstale');
            $table->unsignedBigInteger('id_actif');
            $table->unsignedBigInteger('id_local');
            $table->foreign('id_actif')->references('id')->on('actifs')->onDelete('cascade')->onUpdate('cascade');
            $table->foreign('id_local')->references('id')->on('locals')->onDelete('cascade')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('installations');
    }
};
