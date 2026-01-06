<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
    //return redirect()->route('login');

});

Auth::routes();


Route::middleware(['auth','cliente.activo'])->group(function() {
   // Route::resource('pacientes', App\Http\Controllers\PacienteController::class);
});

Route::middleware(['auth'])->group(function() {
    Route::resource('pacientes', App\Http\Controllers\PacienteController::class);
    Route::resource('medicos', App\Http\Controllers\MedicoController::class);
    Route::resource('citas', App\Http\Controllers\CitaController::class);
    Route::resource('historial-clinicos', App\Http\Controllers\HistorialClinicoController::class);
    Route::resource('pagos', App\Http\Controllers\PagoController::class);
    Route::resource('clientes', App\Http\Controllers\ClienteController::class);
    Route::get('/citas/calendar', [ App\Http\Controllers\CitaController::class, 'calendarView'])
    ->name('citas.calendar');

    Route::get('/citas/calendar/events', [ App\Http\Controllers\CitaController::class, 'calendarEvents'])
        ->name('citas.calendar.events');

    
});




Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

