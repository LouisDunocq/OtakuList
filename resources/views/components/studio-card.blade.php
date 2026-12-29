@props(['studio'])

<article class="oeuvre-card">
    <a href="{{ route('studios.show', $studio) }}" class="oeuvre-card-link">
        <h3>{{ $studio->name }}</h3>
    </a>
    <p>{{ $studio->country }} - fondé en {{ $studio->founded_year }}</p>
    <p>{{ $studio->oeuvres_count ?? $studio->oeuvres->count() }} œuvres</p>
</article>
