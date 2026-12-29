<x-layout.guest>
    <main class="auth-page">
        <div class="auth-card">
            <div class="auth-header">
                <h1>Ajouter une œuvre</h1>
                <p>
                    <a href="{{ route('oeuvres.index') }}">Retour à la liste des œuvres</a>
                </p>
            </div>

            <form method="POST" action="{{ route('oeuvres.store') }}" class="auth-form" enctype="multipart/form-data" novalidate>
                @csrf

                <div class="form-group">
                    <label for="titre">Titre</label>
                    <input id="titre" type="text" name="titre" value="{{ old('titre') }}"
                           class="{{ $errors->has('titre') ? 'is-invalid' : '' }}" autofocus>
                    @error('titre')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-row-grid">
                    <div class="form-group">
                        <label for="type_oeuvre">Type</label>
                        <select id="type_oeuvre" name="type_oeuvre"
                                class="{{ $errors->has('type_oeuvre') ? 'is-invalid' : '' }}">
                            <option value="">-- Choisir --</option>
                            <option value="Anime" @selected(old('type_oeuvre') === 'Anime')>Anime</option>
                            <option value="Manga" @selected(old('type_oeuvre') === 'Manga')>Manga</option>
                        </select>
                        @error('type_oeuvre')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="annee">Année</label>
                        <input id="annee" type="number" name="annee" value="{{ old('annee') }}"
                               class="{{ $errors->has('annee') ? 'is-invalid' : '' }}">
                        @error('annee')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-row-grid">
                    <div class="form-group">
                        <label for="status">Statut</label>
                        <select id="status" name="status"
                                class="{{ $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="">-- Choisir --</option>
                            <option value="en_cours" @selected(old('status') === 'en_cours')>En cours</option>
                            <option value="termine" @selected(old('status') === 'termine')>Terminé</option>
                        </select>
                        @error('status')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nb_episodes_tomes">Épisodes / tomes</label>
                        <input id="nb_episodes_tomes" type="number" name="nb_episodes_tomes"
                               value="{{ old('nb_episodes_tomes') }}"
                               class="{{ $errors->has('nb_episodes_tomes') ? 'is-invalid' : '' }}">
                        @error('nb_episodes_tomes')
                        <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="studio_id">Studio</label>
                    {{-- Liste déroulante remplie avec $studios envoyé par le contrôleur --}}
                    <select id="studio_id" name="studio_id" class="{{ $errors->has('studio_id') ? 'is-invalid' : '' }}">
                        {{-- value="" : aucun studio choisi (le champ est nullable) --}}
                        <option value="">-- Non renseigné --</option>
                        @foreach ($studios as $studio)
                            {{-- old() : on garde le choix si le formulaire est renvoyé avec une erreur --}}
                            <option value="{{ $studio->id }}" @selected(old('studio_id') == $studio->id)>{{ $studio->name }}</option>
                        @endforeach
                    </select>
                    @error('studio_id')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label>Genres</label>
                    {{-- Une case à cocher par genre, la liste $genres vient du contrôleur --}}
                    <div class="genres-checkboxes">
                        @foreach ($genres as $genre)
                            <label class="genre-option">
                                {{-- name="genres[]" : les [] font arriver un TABLEAU d'ids dans le contrôleur --}}
                                {{-- old('genres', []) : on garde les cases cochées si le formulaire revient avec une erreur --}}
                                <input type="checkbox" name="genres[]" value="{{ $genre->id }}"
                                    @checked(in_array($genre->id, old('genres', [])))>
                                {{ $genre->name }}
                            </label>
                        @endforeach
                    </div>
                    @error('genres')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                    {{-- genres.* : erreur sur un des éléments du tableau (un id qui n'existe pas) --}}
                    @error('genres.*')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="image">Image</label>
                    <input id="image" type="file" name="image" accept="image/*"
                           class="{{ $errors->has('image') ? 'is-invalid' : '' }}">
                    @error('image')
                    <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="year" :value="__('Année')" />
                    <x-input id="year" type="number" name="year" :value="old('year')" />
                    @error('year')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <div class="form-group">
                    <x-label for="description" :value="__('Description')" />
                    <textarea id="description" name="description" rows="4">{{ old('description') }}</textarea>
                    @error('description')
                    <span style="color: red; font-size: 0.875rem;">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn-primary">Enregistrer l'œuvre</button>
            </form>
        </div>
    </main>
</x-layout.guest>
