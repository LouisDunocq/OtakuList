<?php
namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Oeuvre;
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
        Schema::create('genre_oeuvre', function (Blueprint $table) {

            $table->foreignId('genre_id')->constrained('genres')->cascadeOnDelete();
            $table->foreignId('oeuvre_id')->constrained('oeuvres')->cascadeOnDelete();
            $table->primary(['genre_id', 'oeuvre_id']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('genre_oeuvre');
    }
};
