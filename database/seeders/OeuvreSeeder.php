<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use App\Models\Studio;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;

class OeuvreSeeder extends Seeder
{
    public function run(): void
    {
        for ($offset = 0; $offset < 100; $offset += 20) {
            $animes = Http::withoutVerifying()->get('https://kitsu.io/api/edge/anime', [
                'page[limit]' => 20,
                'page[offset]' => $offset,
                'sort' => 'popularityRank',
            ])->throw()->json('data');

            foreach ($animes as $a) {
                $attr = $a['attributes'];

                Oeuvre::firstOrCreate(
                    ['titre' => $attr['canonicalTitle'], 'type_oeuvre' => 'Anime'],
                    [
                        'synopsis' => $attr['synopsis'],
                        'annee' => substr($attr['startDate'], 0, 4),
                        'status' => $attr['status'] === 'finished' ? 'termine' : 'en_cours',
                        'nb_episodes_tomes' => $attr['episodeCount'],
                        'image' => $attr['posterImage']['large'] ?? $attr['posterImage']['original'] ?? null,
                        'note' => $attr['averageRating'] / 10,
                    ]
                );
            }
        }

        for ($offset = 0; $offset < 100; $offset += 20) {
            $mangas = Http::withoutVerifying()->get('https://kitsu.io/api/edge/manga', [
                'page[limit]' => 20,
                'page[offset]' => $offset,
                'sort' => 'popularityRank',
            ])->throw()->json('data');

            foreach ($mangas as $m) {
                $attr = $m['attributes'];

                Oeuvre::firstOrCreate(
                    ['titre' => $attr['canonicalTitle'], 'type_oeuvre' => 'Manga'],
                    [
                        'synopsis' => $attr['synopsis'],
                        'annee' => substr($attr['startDate'], 0, 4),
                        'status' => $attr['status'] === 'finished' ? 'termine' : 'en_cours',
                        'nb_episodes_tomes' => $attr['volumeCount'],
                        'image' => $attr['posterImage']['large'] ?? $attr['posterImage']['original'] ?? null,
                        'note' => $attr['averageRating'] / 10,
                    ]
                );
            }
        }
        /**$json = File::get(database_path('seeders/data/oeuvres.json'));
        * $oeuvres = json_decode($json, true);
 *
* foreach ($oeuvres as $o) {
            * $status = $o['statut'] === 'En cours' ? 'en_cours' : 'termine';
 *
* Oeuvre::create([
                * 'titre' => $o['titre_francais'],
                * 'type_oeuvre' => 'Anime',
                * 'annee' => $o['annee_parution'],
                * 'status' => $status,
                * 'nb_episodes_tomes' => $o['nombre_episodes'],
                * 'image' => $o['image_anime'],
            * ]);
 *
* Oeuvre::create([
                * 'titre' => $o['titre_francais'],
                * 'type_oeuvre' => 'Manga',
                * 'annee' => $o['annee_parution'],
                * 'status' => $status,
                * 'nb_episodes_tomes' => $o['nombre_tomes'],
                * 'image' => $o['image_manga'],
            * ]);
         * }*/
    }

}
