@props(['episode'])

<article class="oeuvre-card">
    <h3>Épisode {{ $episode->episode_number }}</h3>
    <p>{{ $episode->title }}</p>
    <p> @if ($episode->release_date)
            Diffusé le {{ \Carbon\Carbon::parse($episode->release_date)->format('d/m/Y') }}
        @else
            Date de diffusion inconnue
        @endif</p>

    @if (auth()->user()?->role === 'administrateur' || auth()->user()?->role === 'contributeur')
        @can('update', $episode)
            <a href="{{ route('episodes.edit', $episode) }}" class="btn-secondary">Modifier</a>
        @endcan

        @can('delete', $episode)
            <form method="POST" action="{{ route('episodes.destroy', $episode) }}" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-secondary"
                        onclick="return confirm('Supprimer cet épisode ?')">Supprimer</button>
            </form>
        @endcan
    @endif
</article>

