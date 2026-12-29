<?php

namespace App\Http\Controllers;

use App\Models\Episode;
use App\Models\Oeuvre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EpisodeController extends Controller
{
     public function create(Oeuvre $oeuvre)
    {
        Gate::authorize('create', Episode::class);

        return view('episodes.create', compact('oeuvre'));
    }

    public function store(Request $request, Oeuvre $oeuvre)
    {
        Gate::authorize('create', Episode::class);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'episode_number' => ['required', 'integer', 'min:1', Rule::unique('episodes')->where('oeuvre_id', $oeuvre->id)],
            'release_date'   => 'nullable|date',
        ], [
            'episode_number.unique' => 'Cet épisode existe déjà pour cette œuvre.',
        ]);

        $oeuvre->episodes()->create($validated);

        return redirect()
            ->route('oeuvres.show', $oeuvre)
            ->with('success', 'Épisode ajouté avec succès.');
    }

    public function edit(Episode $episode)
    {
        Gate::authorize('update', $episode);

        return view('episodes.edit', compact('episode'));
    }

    public function update(Request $request, Episode $episode)
    {
        Gate::authorize('update', $episode);

        $validated = $request->validate([
            'title'          => 'required|string|max:255',
            'episode_number' => ['required', 'integer', 'min:1', Rule::unique('episodes')->where('oeuvre_id', $episode->oeuvre_id)->ignore($episode->id)],
            'release_date'   => 'nullable|date',
        ], [
            'episode_number.unique' => 'Cet épisode existe déjà pour cette œuvre.',
        ]);

        $episode->update($validated);

        return redirect()
            ->route('oeuvres.show', $episode->oeuvre_id)
            ->with('success', 'Épisode mis à jour avec succès.');
    }

    public function destroy(Episode $episode)
    {
        Gate::authorize('delete', $episode);

        $oeuvreId = $episode->oeuvre_id;
        $episode->delete();

        return redirect()
            ->route('oeuvres.show', $oeuvreId)
            ->with('success', 'Épisode supprimé avec succès.');
    }
}
