<?php
use App\Http\Controllers\ProjetsController;
use App\Http\Controllers\CompetencesController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CommentaireController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');


Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::resource('competences', CompetencesController::class);
Route::resource('projets', ProjetsController::class);

Route::get('/commentaires', [CommentaireController::class, 'index'])->name('commentaires.index');
Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');

require __DIR__.'/auth.php';
