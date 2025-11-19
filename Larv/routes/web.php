<?php

use App\Http\Controllers\ImportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PiezaController;




// Route::get('/', function () {
//     return view('welcome');
// });


// Página principal del buscador
Route::get('/', [PiezaController::class, 'index'])->name('buscador.index');
Route::get('/buscador', [PiezaController::class, 'index'])->name('buscador');

// Rutas para búsquedas (API)
Route::prefix('api')->group(function () {
    Route::post('/buscar-general', [PiezaController::class, 'buscarGeneral'])->name('api.buscar.general');
    Route::post('/buscar-filtrado', [PiezaController::class, 'buscarFiltrado'])->name('api.buscar.filtrado');
    Route::get('/autocompletar', [PiezaController::class, 'autocompletar'])->name('api.autocompletar');
    Route::get('/modelos-por-marca', [PiezaController::class, 'getModelosPorMarca'])->name('api.modelos.por.marca');
    Route::get('/anos-por-modelo', [PiezaController::class, 'getAnosPorModelo'])->name('api.anos.por.modelo');
    Route::post('/obtener-detalles', [PiezaController::class, 'obtenerDetallesModelo'])->name('api.obtener.detalles');
    Route::post('/buscar-partgroup', [PiezaController::class, 'buscarPorPartGroup'])->name('api.buscar.partgroup');
    // Route::post('/buscar-partgroup', [PiezaController::class, 'buscarPorPartGroup'])->name('api.buscar.partgroup');
    Route::post('/obtener-detalles-grupo', [PiezaController::class, 'obtenerDetallesGrupo'])->name('api.obtener.detalles.grupo');
});
