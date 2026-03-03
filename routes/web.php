<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserDocumentController;
use App\Http\Controllers\DocumentController;

/* Usuarios */
Route::get('/usuariosDocumentos', [UserDocumentController::class, 'index'])
    ->name('users.index');

Route::get('/users/create', [UserDocumentController::class, 'create'])
    ->name('users.create');

Route::post('/users', [UserDocumentController::class, 'store'])
    ->name('users.store');

Route::get('/usuarios/{user}/edit', [UserDocumentController::class, 'edit'])
    ->name('users.edit');

Route::put('/usuarios/{user}', [UserDocumentController::class, 'update'])
    ->name('users.update');

Route::delete('/usuarios/{user}', [UserDocumentController::class, 'destroy'])
    ->name('users.destroy');

/* Documentos */

Route::get('/usuarios/{user}/documentos', [DocumentController::class, 'index'])
    ->name('documents.index');

Route::get('/usuarios/{user}/documentos/create', [DocumentController::class, 'create'])
    ->name('documents.create');

Route::post('/usuarios/{user}/documentos', [DocumentController::class, 'store'])
    ->name('documents.store');

Route::get('/usuarios/{user}/documentos/{document}/edit', [DocumentController::class, 'edit'])
    ->name('documents.edit');

Route::put('/usuarios/{user}/documentos/{document}', [DocumentController::class, 'update'])
    ->name('documents.update');

Route::delete('/usuarios/{user}/documentos/{document}', [DocumentController::class, 'destroy'])
    ->name('documents.destroy');