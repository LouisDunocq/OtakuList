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
        Schema::create('oeuvres', function (Blueprint $table) {
            $table->id();
            $table->string('titre');
            $table->string('synopsis')->nullable();
            $table->enum('type_oeuvre', ['Manga', 'Anime']);
            $table->integer('annee')->nullable();
            $table->enum('status',['en_cours','termine','a_venir']);
            $table->integer('nb_episodes_tomes')->nullable();
            $table->foreignId('studio_id')->nullable()->constrained();
            $table->string('image')->nullable();
            $table->float('note')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('oeuvres');
    }
};
