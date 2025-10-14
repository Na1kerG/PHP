<?php
use App\Livewire\GestionarClientes;
use Illuminate\Support\Facades\Route;
use App\Livewire\IngresarEquipo;
use App\Livewire\GestionStock;

Route::get('/', function () {
    return redirect()->route('login');
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');
    Route::get('/clientes', GestionarClientes::class)->name('clientes');
    Route::get('/equipos/nuevo', IngresarEquipo::class)->name('equipos.nuevo');
    Route::get('/stock', GestionStock::class)->name('stock');
});

