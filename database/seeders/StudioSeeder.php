<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use App\Models\Studio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class StudioSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Oeuvre::where('type_oeuvre', 'Anime')->get() as $oeuvre) {
            $anime = Http::withoutVerifying()->get('https://kitsu.io/api/edge/anime', [
                'filter[text]' => $oeuvre->titre,
                'page[limit]' => 1,
            ])->json('data.0');

            if (!$anime) {
                continue;
            }

            $response = Http::get("https://kitsu.io/api/edge/anime/{$anime['id']}/anime-productions", [
                'include' => 'producer',
                'page[limit]' => 20,
            ])->throw();

            $producers = collect($response->json('included'))->keyBy('id');

            foreach ($response->json('data') as $production) {
                if ($production['attributes']['role'] !== 'studio') {
                    continue;
                }

                $id = $production['relationships']['producer']['data']['id'];
                $nom = $producers[$id]['attributes']['name'];

                $studio = Studio::firstOrCreate(
                    ['name' => $nom],
                    ['country' => 'Japon',
                        'founded_year' => fake()->numberBetween(1950, 2020)]
                );

                $oeuvre->update(['studio_id' => $studio->id]);
                break;
            }
        }
    }
}
