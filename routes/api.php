<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\SecretariaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\ConsultorioController;
/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});
//rutas del modelo doctor para consumir en el navegador apirest
Route::get('doctores', [DoctorController::class, 'apiIndex']);
Route::get('doctores/{id}', [DoctorController::class, 'apiShow']);
Route::post('doctores', [DoctorController::class, 'apiStore']);
Route::put('doctores/{id}', [DoctorController::class, 'apiUpdate']);
Route::patch('doctores/{id}', [DoctorController::class, 'apiUpdate']);
Route::delete('doctores/{id}', [DoctorController::class, 'apiDestroy']);

//rutas del modelo paciente para consumir en el navegador apirest
Route::get('pacientes', [PacienteController::class, 'apiIndex']);
Route::get('pacientes/{id}', [PacienteController::class, 'apiShow']);
Route::post('pacientes', [PacienteController::class, 'apiStore']);
Route::put('pacientes/{id}', [PacienteController::class, 'apiUpdate']);
Route::patch('pacientes/{id}', [PacienteController::class, 'apiUpdate']);
Route::delete('pacientes/{id}', [PacienteController::class, 'apiDestroy']);

// RUTAS API PARA SECRETARIAS (JSON)
Route::get('secretarias', [SecretariaController::class, 'apiIndex']);
Route::get('secretarias/{id}', [SecretariaController::class, 'apiShow']);
Route::post('secretarias', [SecretariaController::class, 'apiStore']);
Route::put('secretarias/{id}', [SecretariaController::class, 'apiUpdate']);
Route::patch('secretarias/{id}', [SecretariaController::class, 'apiUpdate']);
Route::delete('secretarias/{id}', [SecretariaController::class, 'apiDestroy']);

// RUTAS API PARA USUARIOS (JSON)
Route::get('usuarios', [UsuarioController::class, 'apiIndex']);
Route::get('usuarios/{id}', [UsuarioController::class, 'apiShow']);
Route::post('usuarios', [UsuarioController::class, 'apiStore']);
Route::put('usuarios/{id}', [UsuarioController::class, 'apiUpdate']);
Route::patch('usuarios/{id}', [UsuarioController::class, 'apiUpdate']);
Route::delete('usuarios/{id}', [UsuarioController::class, 'apiDestroy']);

// RUTAS API PARA EVENTOS / RESERVAS (JSON)
Route::get('eventos', [EventController::class, 'apiIndex']);
Route::get('eventos/{id}', [EventController::class, 'apiShow']);
Route::post('eventos', [EventController::class, 'apiStore']);
Route::put('eventos/{id}', [EventController::class, 'apiUpdate']);
Route::patch('eventos/{id}', [EventController::class, 'apiUpdate']);
Route::delete('eventos/{id}', [EventController::class, 'apiDestroy']);

// RUTAS API PARA CONSULTORIOS (JSON)
Route::get('consultorios', [ConsultorioController::class, 'apiIndex']);
Route::get('consultorios/{id}', [ConsultorioController::class, 'apiShow']);
Route::post('consultorios', [ConsultorioController::class, 'apiStore']);
Route::put('consultorios/{id}', [ConsultorioController::class, 'apiUpdate']);
Route::patch('consultorios/{id}', [ConsultorioController::class, 'apiUpdate']);
Route::delete('consultorios/{id}', [ConsultorioController::class, 'apiDestroy']);
