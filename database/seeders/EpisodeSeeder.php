<?php

namespace Database\Seeders;

use App\Models\Episode;
use App\Models\Oeuvre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class EpisodeSeeder extends Seeder
{
    public function run(): void
    {
        foreach (Oeuvre::where('type_oeuvre', 'Anime')->get() as $oeuvre) {
            $anime = Http::get('https://kitsu.io/api/edge/anime', [
                'filter[text]' => $oeuvre->titre,
                'page[limit]' => 1,
            ])->json('data.0');

            if (!$anime) {
                continue;
            }

            $offset = 0;

            do {
                $episodes = Http::get("https://kitsu.io/api/edge/anime/{$anime['id']}/episodes", [
                    'page[limit]' => 20,
                    'page[offset]' => $offset,
                    'sort' => 'number',
                ])->throw()->json('data');

                foreach ($episodes as $e) {
                    Episode::firstOrCreate(
                        ['oeuvre_id' => $oeuvre->id, 'episode_number' => $e['attributes']['number']],
                        [
                            'title' => $e['attributes']['canonicalTitle'] ?? 'Épisode ' . $e['attributes']['number'],
                            'release_date' => $e['attributes']['airdate'] ?? $anime['attributes']['startDate'] ?? now(),
                        ]
                    );
                }

                $offset += 20;
            } while (count($episodes) === 20);
        }
    }
}
