<x-layout.app>
    <div class="oeuvre-form-page">
        <div class="oeuvre-form-card">
            <div class="auth-header">
                <h1>Modifier l'épisode</h1>
                <p>{{ $episode->oeuvre->titre }}</p>
            </div>

            <form class="auth-form" action="{{ route('episodes.update', $episode) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="title">Titre</label>
                    <input type="text" id="title" name="title"
                           class="@error('title') is-invalid @enderror"
                           value="{{ old('title', $episode->title) }}">
                    @error('title')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-grid">
                    <div class="form-group">
                        <label for="episode_number">Numéro</label>
                        <input type="number" id="episode_number" name="episode_number" min="1"
                               class="@error('episode_number') is-invalid @enderror"
                               value="{{ old('episode_number', $episode->episode_number) }}">
                        @error('episode_number')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="release_date">Date de sortie</label>
                        <input type="date" id="release_date" name="release_date"
                               class="@error('release_date') is-invalid @enderror"
                               value="{{ old('release_date', $episode->release_date?->format('Y-m-d')) }}">
                        @error('release_date')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Mettre à jour</button>
                    <a href="{{ route('oeuvres.show', $episode->oeuvre_id) }}" class="btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</x-layout.app>
