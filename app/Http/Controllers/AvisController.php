<?php

namespace App\Http\Controllers;

use App\Models\Avis;
use App\Models\Oeuvre;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class AvisController extends Controller
{
    // Avis d'une œuvre (pour la page de détail)
    public function avisDeLOeuvre(Oeuvre $oeuvre)
    {
        return Avis::with('user')
            ->where('oeuvre_id', $oeuvre->id)
            ->latest()
            ->get();
    }

    // Avis d'un utilisateur (pour son profil)
    public function avisDeLUtilisateur(User $user)
    {
        return Avis::with('oeuvre')
            ->where('user_id', $user->id)
            ->latest()
            ->get();
    }

    public function store(Request $request, Oeuvre $oeuvre)
    {
        Gate::authorize('create', Avis::class);

        $data = $request->validate([
            'content' => ['nullable', 'string', 'max:2000'],
            'note'    => ['required', 'integer', 'between:1,5'],
        ]);

        // Un seul avis par utilisateur et par œuvre (clé primaire composite)
        $dejaAvis = Avis::where('user_id', Auth::id())
            ->where('oeuvre_id', $oeuvre->id)
            ->exists();

        if ($dejaAvis) {
            return back()->withErrors(['note' => 'Vous avez déjà donné votre avis sur cette œuvre.']);
        }

        Avis::create($data + [
                'user_id'   => Auth::id(),
                'oeuvre_id' => $oeuvre->id,
            ]);

        return back()->with('success', 'Avis publié.');
    }

    public function update(Request $request, Oeuvre $oeuvre, User $user)
    {
        $avis = $this->trouverAvis($oeuvre, $user);
        Gate::authorize('update', $avis);

        $data = $request->validate([
            'content' => ['nullable', 'string', 'max:2000'],
            'note'    => ['required', 'integer', 'between:1,5'],
        ]);

        // Query builder : Eloquent ne sait pas faire un UPDATE sur une clé composite
        Avis::where('user_id', $user->id)
            ->where('oeuvre_id', $oeuvre->id)
            ->update($data);

        return back()->with('success', 'Avis modifié.');
    }

    public function destroy(Oeuvre $oeuvre, User $user)
    {
        $avis = $this->trouverAvis($oeuvre, $user);
        Gate::authorize('delete', $avis);

        Avis::where('user_id', $user->id)
            ->where('oeuvre_id', $oeuvre->id)
            ->delete();

        return back()->with('success', 'Avis supprimé.');
    }

    // Retrouve l'avis à partir des deux clés, ou renvoie une 404
    private function trouverAvis(Oeuvre $oeuvre, User $user): Avis
    {
        return Avis::where('user_id', $user->id)
            ->where('oeuvre_id', $oeuvre->id)
            ->firstOrFail();
    }
}
