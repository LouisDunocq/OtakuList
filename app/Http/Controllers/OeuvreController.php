<?php

namespace App\Http\Controllers;

use App\Models\Genre;
use App\Models\Oeuvre;
use App\Models\Studio;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class OeuvreController extends Controller
{
    private const COOKIE = 60 * 24 * 30;

    private const MEDIA_PATH = 'medias'; // lieu ou on stoke les img (storage/app/public/medias)

    public function index(Request $request): Response
    {
        $search = $request->has('search')
            ? ($request->query('search') ?: null)
            : $request->cookie('search');

        $oeuvres = Oeuvre::query()
            ->ofTitre($search)
            ->get();

        return response()
            ->view('oeuvres.index', [
                'oeuvres' => $oeuvres,
                'search' => $search,
            ])
            ->cookie('search', (string) $search, self::COOKIE);
    }

    public function show($id)
    {
        $oeuvre = Oeuvre::with(['avis.user', 'genres', 'studio', 'episodes'])->findOrFail($id);
        Gate::authorize('view', $oeuvre);

        $avis = $oeuvre->avis->sortByDesc('created_at');

        $dejaAvis = auth()->check()
            ? $avis->contains('user_id', auth()->id())
            : false;

        return view('oeuvres.show', compact('oeuvre', 'avis', 'dejaAvis'));
    }

    public function destroy($id)
    {
        $oeuvre = Oeuvre::findOrFail($id);
        Gate::authorize('delete', $oeuvre);

        // suppression de l'image si uploader
        if ($oeuvre->hasUploadedImage()) {
            Storage::disk('public')->delete($oeuvre->image);
        }

        $oeuvre->delete();
        return redirect()->route('oeuvres.index')->with('success', 'Oeuvre supprimée avec succès.');
    }

    public function edit($id)
    {
        $oeuvre = Oeuvre::findOrFail($id);
        Gate::authorize('update', $oeuvre);

        return view('oeuvres.edit', [
            'oeuvre'  => $oeuvre,
            'studios' => Studio::orderBy('name')->get(),
            'genres'   => Genre::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, $id)
    {
        $oeuvre = Oeuvre::findOrFail($id);
        Gate::authorize('update', $oeuvre);

        $validated = $request->validate([
            'titre'             => 'required|string|max:255',
            'type_oeuvre'       => 'required|in:Anime,Manga',
            'annee'             => 'required|integer|min:1900|max:' . (date('Y')),
            'status'            => 'required|in:en_cours,termine',
            'nb_episodes_tomes' => 'nullable|integer|min:0',
            'studio_id'            => 'nullable|exists:studios,id',
            // 'image'             => 'nullable|string|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'genres'   => 'nullable|array',           // le champ est un tableau
            'genres.*' => 'exists:genres,id',         // chaque id coché existe bien dans la table genres
        ]);

        $oeuvre->titre             = $request->input('titre');
        $oeuvre->type_oeuvre       = $request->input('type_oeuvre');
        $oeuvre->annee             = $request->input('annee');
        $oeuvre->status            = $request->input('status');
        $oeuvre->nb_episodes_tomes = $request->input('nb_episodes_tomes');
        //$oeuvre->studio            = $request->input('studio');
        $oeuvre->studio_id = $request->input('studio_id');
        $oeuvre->genres()->sync($request->input('genres', []));
        if ($request->hasFile('image')) {  // on touche à l'image que si on a un nouveau fichier
            $file = $request->file('image');

            // enregistrement nouveau fichier (comme dans le store)
            $filename = Str::uuid() . '.' . $file->extension();
            $newPath = $file->storeAs(self::MEDIA_PATH, $filename, 'public');

            // suppression ancien fichier si c'était un uploader
            if ($oeuvre->hasUploadedImage()) {
                Storage::disk('public')->delete($oeuvre->image);
            }

            // Le nouveau chemin remplace l'ancien en base
            $oeuvre->image = $newPath;
        }

        $oeuvre->save();
        return redirect()
            ->route('oeuvres.index')
            ->with('success', 'Œuvre mise à jour avec succès.');
    }

    public function create()
    {
        Gate::authorize('create', Oeuvre::class);
        return view('oeuvres.create', ['studios' => Studio::orderBy('name')->get(), 'genres' => Genre::orderBy('name')->get(),]);
    }

    public function store(Request $request)
    {
        Gate::authorize('create', Oeuvre::class);

        $validated = $request->validate([
            'titre'             => 'required|string|max:255',
            'type_oeuvre'       => 'required|in:Anime,Manga',
            'annee'             => 'required|integer|min:1900|max:' . date('Y'),
            'status'            => 'required|in:en_cours,termine',
            'nb_episodes_tomes' => 'nullable|integer|min:0',
            'studio_id' => 'nullable|exists:studios,id',
            // 'image'             => 'nullable|string|max:2048',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:2048',
            'genres'   => 'nullable|array',           // le champ est un tableau
            'genres.*' => 'exists:genres,id',         // chaque id coché existe bien dans la table genres
        ]);

        // nouvelle vérification pour l'image
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = Str::uuid() . '.' . $file->extension();
            $validated['image'] = $file->storeAs(self::MEDIA_PATH, $filename, 'public');
        }

        $oeuvre = Oeuvre::create($validated);
        // sync : remplit la table pivot genre_oeuvre avec les genres cochés
        $oeuvre->genres()->sync($request->input('genres', []));

        // on met les genres de côté : ce n'est pas une colonne de la table oeuvres (ils passent par la table pivot)
        $genres = $validated['genres'] ?? [];
        unset($validated['genres']);

        // return view('oeuvres.create', ['studios' => Studio::orderBy('name')->get()], redirect()->route('oeuvres.index')->with('success', 'Œuvre ajoutée avec succès.'));
        return redirect()->route('oeuvres.index')->with('success', 'Œuvre ajoutée avec succès.');

    }
}
