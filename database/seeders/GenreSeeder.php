<?php

namespace Database\Seeders;

use App\Models\Genre;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $url = 'https://kitsu.io/api/edge/genres?page[limit]=20&page[offset]=0';


        while ($url) {
            $response = Http::withHeaders(['Accept' => 'application/vnd.api+json'])
                ->timeout(15)
                ->retry(3, 500)
                ->get($url)
                ->throw()
                ->json();

            foreach ($response['data'] as $g) {
                Genre::updateOrCreate(
                    ['name' => $g['attributes']['name']],
                    ['description' => $g['attributes']['description'] ?? null]
                );
            }
            $url = $response['links']['next'] ?? null;
        }
    }
}
