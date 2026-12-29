@props(['oeuvre'])

<a href="{{ route('oeuvres.show', $oeuvre->id) }}">{{-- balise a qui transforme la carte en lein --}}
<article class="oeuvre-card">
    <a href="{{ route('oeuvres.show', $oeuvre->id) }}" class="oeuvre-card-link">
        @if ($oeuvre->image)
            <img src="{{ $oeuvre->image_url }}" alt="Affiche de {{ $oeuvre->titre }}">
        @endif
        <h3>{{ $oeuvre->titre }}</h3>
    </a>
    <p>{{ $oeuvre->type_oeuvre }} - {{$oeuvre->annee }}</p>
    <p>Statut : {{ $oeuvre->status }}</p>
    <p>{{ $oeuvre->nb_episodes_tomes }} épisodes/tomes</p>
    <p>Genres :
        @foreach ($oeuvre->genres as $genre)
            {{ $genre->name }}@if (! $loop->last), @endif
        @endforeach
    </p>
    <p>
        Studio :
        @if ($oeuvre->studio)
            <a href="{{ route('studios.show', $oeuvre->studio) }}">{{ $oeuvre->studio->name }}</a>
        @else
            Non renseigné
        @endif
    </p>
    @if (auth()->user()?->role === 'administrateur' || auth()->user()?->role === 'contributeur')
    <div class="card-actions">
        <a href="{{ route('oeuvres.edit', $oeuvre->id) }}" class="btn-card-edit">Edit</a>

        <form action="{{ route('oeuvres.destroy', $oeuvre->id) }}" method="POST" onsubmit="return confirm('Supprimer cette œuvre ?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-card-delete">Supprimer</button>
        </form>
    </div>
    @endif
</article>
</a>
