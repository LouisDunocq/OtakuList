<?php

use App\Http\Controllers\EpisodeController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\StudioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AvisController;

Route::get('/', [OeuvreController::class, 'index'])->name('accueil');
Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');
Route::get('/catalogue', [OeuvreController::class, 'index'])->name('oeuvres');

Route::get('/presentation', function () {
    return view('presentations.presentation');
})->name('presentation');

Route::get('/contact', function () {
    return view('presentations.contact');
})->name('contact');

Route::get('/ajout', function () {
    return view('oeuvres.create');
})->name('ajout');

Route::middleware('auth')->group(function () {
    Route::get('/profil', function () {
        $user = auth()->user();
        $oeuvres = \App\Models\Oeuvre::all();
        return view('auth.profile', compact('user', 'oeuvres'));
    })->name('profile.edit');
    Route::post('/lectures', [LectureController::class, 'store'])->name('lectures.store');
    Route::put('/lectures/{oeuvre}', [LectureController::class, 'update'])->name('lectures.update');
    Route::delete('/lectures/{oeuvre}', [LectureController::class, 'destroy'])->name('lectures.destroy');
    Route::resource('oeuvres', OeuvreController::class)->except(['index', 'show']);

    Route::get('/oeuvres/{oeuvre}/episodes/create', [EpisodeController::class, 'create'])->name('episodes.create');
    Route::post('/oeuvres/{oeuvre}/episodes', [EpisodeController::class, 'store'])->name('episodes.store');
    Route::get('/episodes/{episode}/edit', [EpisodeController::class, 'edit'])->name('episodes.edit');
    Route::put('/episodes/{episode}', [EpisodeController::class, 'update'])->name('episodes.update');
    Route::delete('/episodes/{episode}', [EpisodeController::class, 'destroy'])->name('episodes.destroy');
    Route::post('/oeuvres/{oeuvre}/avis', [AvisController::class, 'store'])->name('avis.store');
    Route::put('/oeuvres/{oeuvre}/avis/{user}', [AvisController::class, 'update'])->name('avis.update');
    Route::delete('/oeuvres/{oeuvre}/avis/{user}', [AvisController::class, 'destroy'])->name('avis.destroy');
});

Route::get('/oeuvres/{oeuvre}', [OeuvreController::class, 'show'])->name('oeuvres.show');
Route::get('/studios', [StudioController::class, 'index'])->name('studios.index');
Route::get('/studios/{studio}', [StudioController::class, 'show'])->name('studios.show');




Route::fallback(function () {
    return view('error404');
});
