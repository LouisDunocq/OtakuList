<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Oeuvre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class OeuvreGenreSeeder extends Seeder{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (Oeuvre::all() as $oeuvre) {
            $type = strtolower($oeuvre->type_oeuvre);

            $data = Http::withHeaders(['Accept' => 'application/vnd.api+json'])->timeout(15)->retry(3, 500)->get("https://kitsu.io/api/edge/{$type}", ['filter[text]' => $oeuvre->titre, 'page[limit]'  => 1, 'include'      => 'genres'])
                ->throw()
                ->json();

            $ids = [];

            foreach ($data['included'] ?? [] as $genre) {
                $local = Genre::where('name', $genre['attributes']['name'])->first();

                if ($local) {
                    $ids[] = $local->id;
                }
            }

            $oeuvre->genres()->sync($ids);
            usleep(300000);

        }
    }
}
