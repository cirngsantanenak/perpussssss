
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\BukuController;

Route::get('/', function () {
    return redirect('/penerbit');
});

// Penerbit
Route::get('/penerbit', [PenerbitController::class, 'index']);
Route::get('/penerbit/create', [PenerbitController::class, 'create']);
Route::post('/penerbit', [PenerbitController::class, 'store']);
Route::get('/penerbit/{id}/edit', [PenerbitController::class, 'edit']);
Route::put('/penerbit/{id}', [PenerbitController::class, 'update']);
Route::delete('/penerbit/{id}', [PenerbitController::class, 'destroy']);

// Buku
Route::get('/buku', [BukuController::class, 'index']);
Route::get('/buku/create', [BukuController::class, 'create']);
Route::post('/buku', [BukuController::class, 'store']);
Route::get('/buku/{id}/edit', [BukuController::class, 'edit']);
Route::put('/buku/{id}', [BukuController::class, 'update']);
Route::delete('/buku/{id}', [BukuController::class, 'destroy']);
