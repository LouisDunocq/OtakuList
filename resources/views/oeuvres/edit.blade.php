<x-layout.app>

<div class="oeuvre-form-page">
    <div class="oeuvre-form-card">
        <div class="auth-header">
            <h1>Modifier l'œuvre</h1>
            <p>{{ $oeuvre->titre }}</p>
        </div>

        <form class="auth-form" action="{{ route('oeuvres.update', $oeuvre->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="titre">Titre</label>
                <input type="text" class="@error('titre') is-invalid @enderror" id="titre" name="titre" value="{{ old('titre', $oeuvre->titre) }}">
                @error('titre')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-row-grid">
                <div class="form-group">
                    <label for="type_oeuvre">Type d'œuvre</label>
                    <select class="@error('type_oeuvre') is-invalid @enderror" id="type_oeuvre" name="type_oeuvre" >
                        <option value="Anime" {{ old('type_oeuvre', $oeuvre->type_oeuvre) === 'Anime' ? 'selected' : '' }}>Anime</option>
                        <option value="Manga" {{ old('type_oeuvre', $oeuvre->type_oeuvre) === 'Manga' ? 'selected' : '' }}>Manga</option>
                    </select>
                    @error('type_oeuvre')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="status">Statut</label>
                    <select class="@error('status') is-invalid @enderror" id="status" name="status" >
                        <option value="en_cours" {{ old('status', $oeuvre->status) === 'en_cours' ? 'selected' : '' }}>En cours</option>
                        <option value="termine" {{ old('status', $oeuvre->status) === 'termine' ? 'selected' : '' }}>Terminé</option>
                    </select>
                    @error('status')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-row-grid">
                <div class="form-group">
                    <label for="annee">Année de parution</label>
                    <input type="number" class="@error('annee') is-invalid @enderror" id="annee" name="annee" value="{{ old('annee', $oeuvre->annee) }}" min="1900" max="{{ date('Y') + 5 }}" >
                    @error('annee')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="nb_episodes_tomes">Épisodes / Tomes</label>
                    <input type="number" class="@error('nb_episodes_tomes') is-invalid @enderror" id="nb_episodes_tomes" name="nb_episodes_tomes" value="{{ old('nb_episodes_tomes', $oeuvre->nb_episodes_tomes) }}" min="0">
                    @error('nb_episodes_tomes')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="studio_id">Studio</label>
                <select id="studio_id" name="studio_id" class="@error('studio_id') is-invalid @enderror">
                    <option value="">-- Non renseigné --</option>
                    @foreach ($studios as $studio)
                        {{-- old('studio_id', valeur actuelle) : le choix précédent, sinon le studio actuel de l'œuvre --}}
                        <option value="{{ $studio->id }}" @selected(old('studio_id', $oeuvre->studio_id) == $studio->id)>{{ $studio->name }}</option>
                    @endforeach
                </select>
                @error('studio_id')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label>Genres</label>
                <div class="genres-checkboxes">
                    @foreach ($genres as $genre)
                        <label class="genre-option">
                            {{-- old('genres', ...) : le choix précédent, sinon les genres actuels de l'œuvre --}}
                            {{-- pluck('id')->all() : transforme la collection de genres en simple tableau d'ids --}}
                            <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                @checked(in_array($genre->id, old('genres', $oeuvre->genres->pluck('id')->all())))>
                            {{ $genre->name }}
                        </label>
                    @endforeach
                </div>
                @error('genres')
                <span class="error-message">{{ $message }}</span>
                @enderror
                @error('genres.*')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="image">Image</label>

                @if ($oeuvre->image)
                    <img src="{{ $oeuvre->image_url }}" alt="Image actuelle de {{ $oeuvre->titre }}" width="120">
                @endif

                <input type="file" class="@error('image') is-invalid @enderror" id="image" name="image" accept="image/*">

                @error('image')
                <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-primary">Mettre à jour</button>
                <a href="{{ route('oeuvres.index') }}" class="btn-secondary">Annuler</a>
            </div>
        </form>
    </div>
</div>
</x-layout.app>
