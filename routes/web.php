<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerrellController;

//Seccion principal del formulario Merrell
Route::get('/merrell', [MerrellController::class, 'index'])->name('merrell.form');
//Ruta para procesar el envío de datos por fetch
Route::post('/merrell/enviar', [MerrellController::class, 'enviar'])->name('merrell.enviar');
