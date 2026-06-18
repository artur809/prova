<?php
 
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PostagemController;
use App\Http\Controllers\ComentarioController;
use Illuminate\Support\Facades\Route;
 
Route::get('/', [PostagemController::class, 'index'])->name('index');
 
Route::get('/categoria', [CategoriaController::class, 'index'])->name('categoria.index');
Route::get('/categoria/create', [CategoriaController::class, 'create'])->name('categoria.create');
Route::post('/categoria', [CategoriaController::class, 'store'])->name('categoria.store');
Route::get('/categoria/{id}/edit', [CategoriaController::class, 'edit'])->name('categoria.edit');
Route::post('/categoria/{id}/update', [CategoriaController::class, 'update'])->name('categoria.update');
Route::post('/categoria/{id}/destroy', [CategoriaController::class, 'destroy'])->name('categoria.destroy');
Route::get('/categoria/search', [CategoriaController::class, 'search'])->name('categoria.search');
 
Route::get('/postagem/create', [PostagemController::class, 'create'])->name('postagem.create');
Route::post('/postagem', [PostagemController::class, 'store'])->name('postagem.store');
 
Route::post('/comentario/{id}', [ComentarioController::class, 'store'])->name('comentario.store');
 