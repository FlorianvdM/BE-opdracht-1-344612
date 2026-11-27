<?php

use App\Http\Controllers\AllergeenController;
use App\Http\Controllers\LeverancierController;
use App\Http\Controllers\LeveringController;
use App\Http\Controllers\MagazijnController;
use App\Http\Controllers\NieuweLeveringController;
use App\Http\Controllers\OverzichtAllergenenController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WijzigLeverancierController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $rol = Auth::user()->role;

    return view('dashboard', [
        'rol' => $rol,
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Overzicht Magazijn Jamin (Wireframe 1)
    Route::get('/magazijn', [MagazijnController::class, 'index'])->name('magazijn.index');

    // Detailscherm Leveringsinformatie (Wireframe 2)
    Route::get('/levering/{productId}', [LeveringController::class, 'show'])->name('levering.show');

    // Detailscherm Allergeneninformatie (Wireframe 3)
    Route::get('/allergeen/{productId}', [AllergeenController::class, 'show'])->name('allergeen.show');

    // Opdracht 2 Overzicht leveranciers (Wireframe 01)
    Route::get('/leveranciers', [LeverancierController::class, 'index'])->name('leveranciers.index');

    // Opdracht 2 Geleverde producten van een leverancier (Wireframe 02 en 03)
    Route::get('/leveranciers/{id}/producten', [LeverancierController::class, 'producten'])
        ->whereNumber('id')
        ->name('leveranciers.producten');

    // Opdracht 2 formulier "Levering product" tonen (Wireframe 04)
    Route::get('/leveranciers/{leverancierId}/producten/{productId}/levering', [NieuweLeveringController::class, 'create'])
        ->whereNumber(['leverancierId', 'productId'])
        ->name('leveranciers.levering.create');

    // Opdracht 2 nieuwe levering opslaan
    Route::post('/leveranciers/{leverancierId}/producten/{productId}/levering', [NieuweLeveringController::class, 'store'])
        ->whereNumber(['leverancierId', 'productId'])
        ->name('leveranciers.levering.store');

    // Opdracht 3 Overzicht leveranciers met pagination (Wireframe-02)
    Route::get('/wijzigen-leveranciers', [WijzigLeverancierController::class, 'index'])
        ->name('leveranciers.wijzigen.index');

    // Opdracht 3 Leverancier Details (Wireframe-03)
    Route::get('/wijzigen-leveranciers/{id}', [WijzigLeverancierController::class, 'show'])
        ->whereNumber('id')
        ->name('leveranciers.wijzigen.show');

    // Opdracht 3 formulier Wijzig Leveranciergegevens (Wireframe-04)
    Route::get('/wijzigen-leveranciers/{id}/wijzig', [WijzigLeverancierController::class, 'edit'])
        ->whereNumber('id')
        ->name('leveranciers.wijzigen.edit');

    // Opdracht 3 wijzigingen opslaan (knop Sla op)
    Route::put('/wijzigen-leveranciers/{id}', [WijzigLeverancierController::class, 'update'])
        ->whereNumber('id')
        ->name('leveranciers.wijzigen.update');

    // Opdracht 4 Overzicht Allergenen met keuzelijst en pagination (Wireframe-02)
    Route::get('/overzicht-allergenen', [OverzichtAllergenenController::class, 'index'])
        ->name('allergenen.index');

    // Opdracht 4 Overzicht leverancier gegevens van een product (Wireframe-03 en 04)
    Route::get('/overzicht-allergenen/{productId}/leverancier', [OverzichtAllergenenController::class, 'leverancier'])
        ->whereNumber('productId')
        ->name('allergenen.leverancier');
});

require __DIR__.'/auth.php';