<x-layout.app>
    <main class="oeuvre-form-page">
        <div class="oeuvre-form-card">
            <div class="auth-header">
                <h1>Ajouter un épisode</h1>
                <p>{{ $oeuvre->titre }}</p>
            </div>

            <form method="POST" action="{{ route('episodes.store', $oeuvre) }}" class="auth-form" novalidate>
                @csrf

                <div class="form-group">
                    <label for="title">Titre</label>
                    <input id="title" type="text" name="title" value="{{ old('title') }}"
                           class="{{ $errors->has('title') ? 'is-invalid' : '' }}" autofocus>
                    @error('title')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-grid">
                    <div class="form-group">
                        <label for="episode_number">Numéro</label>
                        <input id="episode_number" type="number" name="episode_number" min="1"
                               value="{{ old('episode_number') }}"
                               class="{{ $errors->has('episode_number') ? 'is-invalid' : '' }}">
                        @error('episode_number')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="release_date">Date de sortie</label>
                        <input id="release_date" type="date" name="release_date"
                               value="{{ old('release_date') }}"
                               class="{{ $errors->has('release_date') ? 'is-invalid' : '' }}">
                        @error('release_date')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn-primary">Enregistrer l'épisode</button>
                    <a href="{{ route('oeuvres.show', $oeuvre) }}" class="btn-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </main>
</x-layout.app>
