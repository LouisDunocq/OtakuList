<?php

namespace App\Http\Controllers;

use App\Models\Lecture;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LectureController extends Controller
{
    use AuthorizesRequests;
    /**
     * Ajoute une nouvelle lecture en cours pour l'utilisateur connecté.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Lecture::class);

        $validated = $request->validate([
            'oeuvre_id' => 'required|exists:oeuvres,id',
            'nb_episodes'=> 'required|integer|min:0',
        ]);
        $user = Auth::user();
        if ($user->lectures()->where('oeuvre_id', $validated['oeuvre_id'])->exists()) {
            return back()->with('error', 'Cette œuvre est déjà dans votre liste de lectures.');
        }

        $user->lectures()->attach($validated['oeuvre_id'], [
            'nb_episodes' => $validated['nb_episodes'],
        ]);

        return back()->with('success', 'Lecture ajoutée avec succès.');
    }

    /**
     * Met à jour le statut d'une lecture.
     */
    public function update(Request $request, $oeuvreId)
    {
        $user = Auth::user();

        $lecture = Lecture::where('user_id', $user->id)
            ->where('oeuvre_id', $oeuvreId)
            ->firstOrFail();
        $this->authorize('update', $lecture);
        $validated = $request->validate([
            'nb_episodes' => 'required|integer|min:0',]);
        $user->lectures()->updateExistingPivot($oeuvreId, [
            'nb_episodes' => $validated['nb_episodes'],]);
        return back()->with('success', 'Lecture mise à jour avec succès.');
    }

    /**
     * Supprime une lecture de la liste de l'utilisateur.
     */
    public function destroy($oeuvreId)
    {
        $user = Auth::user();
        $lecture = Lecture::where('user_id', $user->id)->where('oeuvre_id', $oeuvreId)->firstOrFail();
        $this->authorize('delete', $lecture);
        $user->lectures()->detach($oeuvreId);

        return back()->with('success', 'Lecture supprimée avec succès.');
    }
}
