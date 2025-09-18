<?php

use App\Http\Controllers\UsuarioController;

// ✅ Coloque essa rota antes do resource
Route::get('/usuarios/relatorio', [UsuarioController::class, 'relatorio'])->name('usuarios.relatorio');

Route::get('/usuarios/{id}/aprovar', [UsuarioController::class, 'aprovar'])->name('usuarios.aprovar');
Route::get('/usuarios/{id}/reprovar', [UsuarioController::class, 'reprovarForm'])->name('usuarios.reprovar.form');
Route::post('/usuarios/{id}/reprovar', [UsuarioController::class, 'reprovarSalvar'])->name('usuarios.reprovar.salvar');

// ✅ Esta vem por último
Route::resource('usuarios', UsuarioController::class);