@props(['oeuvre'])

<div class="lecture-item">
    <div class="lecture-item-info">
        <strong>{{ $oeuvre->titre }}</strong>
        <p class="lecture-item-progress">
            {{ $oeuvre->pivot->nb_episodes }} épisode(s) / tome(s) vu(s)
        </p>
    </div>

    <div class="lecture-item-actions">
        <button type="button"
                class="btn-primary"
                onclick="document.getElementById('modal-edit-{{ $oeuvre->id }}').classList.add('is-open')">
            Modifier
        </button>

        <button type="button"
                class="btn-secondary"
                onclick="document.getElementById('modal-delete-{{ $oeuvre->id }}').classList.add('is-open')">
            Supprimer
        </button>
    </div>
</div>

<!-- MODALE DE MODIFICATION -->
<div id="modal-edit-{{ $oeuvre->id }}" class="lecture-modal-overlay">
    <div class="auth-card lecture-modal-box">
        <div class="auth-header">
            <h1>Modifier : {{ $oeuvre->titre }}</h1>
        </div>

        <form action="{{ route('lectures.update', $oeuvre->id) }}" method="POST" class="auth-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="nb_episodes-{{ $oeuvre->id }}">Épisodes / tomes vus</label>
                <input id="nb_episodes-{{ $oeuvre->id }}" type="number" name="nb_episodes" value="{{ $oeuvre->pivot->nb_episodes }}" min="0" required>
            </div>

            <div class="lecture-modal-footer">
                <button type="submit" class="btn-primary">Enregistrer</button>
                <button type="button"
                        onclick="document.getElementById('modal-edit-{{ $oeuvre->id }}').classList.remove('is-open')"
                        class="btn-secondary">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>

<!-- MODALE DE SUPPRESSION -->
<div id="modal-delete-{{ $oeuvre->id }}" class="lecture-modal-overlay">
    <div class="auth-card lecture-modal-box lecture-modal-box--sm">
        <div class="auth-header">
            <h1>Supprimer la lecture</h1>
            <p>Voulez-vous vraiment retirer <strong>{{ $oeuvre->titre }}</strong> de votre liste ?</p>
        </div>

        <form action="{{ route('lectures.destroy', $oeuvre->id) }}" method="POST" class="auth-form">
            @csrf
            @method('DELETE')

            <div class="lecture-modal-footer">
                <button type="submit" class="btn-primary">Confirmer</button>
                <button type="button"
                        onclick="document.getElementById('modal-delete-{{ $oeuvre->id }}').classList.remove('is-open')"
                        class="btn-secondary">
                    Annuler
                </button>
            </div>
        </form>
    </div>
</div>
