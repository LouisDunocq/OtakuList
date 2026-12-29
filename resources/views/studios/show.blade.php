<x-layout.app>
    <section class="studio-header">
        <div>
            <h1>{{ $studio->name }}</h1>
            <p>{{ $studio->country }} — fondé en {{ $studio->founded_year }}</p>
        </div>
        <a href="{{ route('studios.index') }}" class="btn-secondary">← Retour aux studios</a>
    </section>

    <h2 class="section-subtitle">Œuvres du studio</h2>

    <div class="oeuvre-grid">
        @forelse ($studio->oeuvres as $oeuvre)
            <x-oeuvre-card :oeuvre="$oeuvre" />
        @empty
            <p>Aucune œuvre pour ce studio.</p>
        @endforelse
    </div>
</x-layout.app>
