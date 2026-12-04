<?php

use App\Http\Controllers\PetitionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PetitionController::class, 'create'])->name('petitions.create');
Route::get('/petitions', [PetitionController::class, 'index'])->name('petitions.index');
Route::post('/petitions', [PetitionController::class, 'store'])->name('petitions.store');
Route::get('/petitions/{petition}', [PetitionController::class, 'show'])->name('petitions.show');
Route::get('/petitions/{petition}/documents/{document}/preview', [PetitionController::class, 'preview'])
    ->scopeBindings()
    ->name('petitions.documents.preview');
Route::get('/petitions/{petition}/documents/{document}', [PetitionController::class, 'download'])
    ->scopeBindings()
    ->name('petitions.documents.download');
