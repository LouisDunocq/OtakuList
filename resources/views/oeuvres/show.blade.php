{{-- On réutilise le même layout que la liste (header + footer) --}}
<x-layout.app>
    <article class="oeuvre-detail {{ $oeuvre->type_oeuvre === 'Anime' ? 'oeuvre-detail--with-episodes' : '' }}">
        <h1>{{ $oeuvre->titre }}</h1>

        {{-- Si l'œuvre a une image on l'affiche, sinon on affiche le placeholder --}}
        {{-- asset() construit l'URL vers un fichier du dossier public/ --}}
        @if ($oeuvre->image)
            <img src="{{ $oeuvre->image_url }}"
                 alt="Affiche de {{ $oeuvre->titre }}"
                 width="300">
        @else
            <img src="{{ asset('images/placeholder.svg') }}"
                 alt="Aucune image disponible"
                 width="300">
        @endif

        <div class="oeuvre-info">
            <p>{{ $oeuvre->type_oeuvre }} - {{ $oeuvre->annee }}</p>

            {{-- En base on stocke "en_cours", "termine", "a_venir" : on les traduit en texte lisible --}}
            {{-- match() renvoie la valeur qui correspond à $oeuvre->status --}}
            <p>Statut : {{ match ($oeuvre->status) {
                'en_cours' => 'En cours',
                'termine'  => 'Terminé',
                'a_venir'  => 'À venir',
                default    => $oeuvre->status,
            } }}</p>
            <p>Genres :
                @foreach ($oeuvre->genres as $genre)
                    {{ $genre->name }}@if (! $loop->last), @endif
                @endforeach
            </p>
            <p>{{ $oeuvre->nb_episodes_tomes }} épisodes/tomes</p>
            <p>
                Studio :
                @if ($oeuvre->studio)
                    <a href="{{ route('studios.show', $oeuvre->studio) }}">{{ $oeuvre->studio->name }}</a>
                @else
                    Non renseigné
                @endif
            </p>
            {{-- note et synopsis peuvent être vides (nullable dans la migration) --}}
            {{-- Avec l'opérateur ??, on affiche un texte de secours si la valeur est null --}}
            <p>Note : {{ $oeuvre->note ?? 'Non notée' }}</p>

            <h2>Synopsis</h2>
            <p>{{ $oeuvre->synopsis ?? 'Aucun synopsis pour le moment.' }}</p>

            {{-- Lien de retour vers la liste, via le nom de la route --}}
            <a href="{{ route('oeuvres.index') }}">← Retour à la liste</a>
        </div>

        @if ($oeuvre->type_oeuvre === 'Anime')
            <aside class="oeuvre-episodes">
                <h2>Épisodes</h2>
                @if (auth()->user()?->role === 'administrateur' || auth()->user()?->role === 'contributeur')

                    @can('create', App\Models\Episode::class)
                        <a href="{{ route('episodes.create', $oeuvre) }}" class="btn-primary">Ajouter un épisode</a>
                    @endcan
                @endif
                <div class="oeuvres-grid">
                    @forelse ($oeuvre->episodes->sortBy('episode_number') as $episode)
                        <x-episode-card :episode="$episode" />
                    @empty
                        <p>Aucun épisode pour le moment.</p>
                    @endforelse
                </div>
            </aside>
        @endif
    </article>

    <section class="oeuvre-avis mt-8 space-y-6">
        <div class="flex items-center justify-between">
            <h2>Avis des utilisateurs</h2>

            @auth
                @if ($dejaAvis)
                    <p class="text-sm text-gray-500">Vous avez déjà donné votre avis sur cette œuvre.</p>
                @else
                    <x-form-avis :oeuvre="$oeuvre" />
                @endif
            @endauth
        </div>

        <x-liste-avis :avis="$avis" />
    </section>



</x-layout.app>
