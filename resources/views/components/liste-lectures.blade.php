@props(['lectures', 'oeuvres'])

<div>
    <div class="auth-header lectures-header">
        <h1>Mes lectures en cours</h1>
        <button type="button"
                onclick="document.getElementById('modal-create-lecture').classList.add('is-open')"
                class="btn-primary">
            + Ajouter une lecture
        </button>
    </div>

    @if(empty($lectures) || $lectures->isEmpty())
        <p class="lectures-empty">Vous n'avez aucune lecture enregistrée pour le moment.</p>
    @else
        <div class="lectures-grid">
            @foreach($lectures as $oeuvre)
                <x-lecture-card :oeuvre="$oeuvre" />
            @endforeach
        </div>
    @endif
</div>

<!-- MODALE D'AJOUT -->
<div id="modal-create-lecture" class="lecture-modal-overlay">
    <div class="auth-card lecture-modal-box">
        <div class="auth-header">
            <h1>Ajouter une lecture</h1>
        </div>

        <form action="{{ route('lectures.store') }}" method="POST" class="auth-form">
            @csrf

            <div class="form-group">
                <label for="oeuvre_id">Œuvre</label>
                <select id="oeuvre_id" name="oeuvre_id" required>
                    <option value="">-- Choisir une œuvre --</option>
                    @foreach($oeuvres as $oeuvre)
                        <option value="{{ $oeuvre->id }}">{{ $oeuvre->titre }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="nb_episodes">Épisodes / tomes vus</label>
                <input id="nb_episodes" type="number" name="nb_episodes" value="0" min="0" required>
            </div>

            <div class="lecture-modal-footer">
                <button type="submit" class="btn-primary">Ajouter</button>
                <button type="button"
                        onclick="document.getElementById('modal-create-lecture').classList.remove('is-open')"
                        class="btn-secondary">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>
