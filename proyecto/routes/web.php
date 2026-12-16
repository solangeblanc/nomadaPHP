<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\ResenaController;
use App\Http\Controllers\FavoritoController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\AdministracionController;
use App\Http\Controllers\ComprobanteController;

Route::get('/idioma/{idioma}', function (string $idioma) {
    abort_unless(in_array($idioma, ['es', 'en']), 404);
    session(['idioma' => $idioma]);
    return back();
})->name('idioma');

Route::get('/', [InicioController::class, 'index'])->name('inicio');
Route::get('/excursiones/{excursion:slug}', [InicioController::class, 'show'])->name('excursiones.ver');
Route::get('/excursiones/{excursion}/cupos', [InicioController::class, 'cupos'])->name('excursiones.cupos');
Route::get('/contacto', [ContactoController::class, 'show'])->name('contacto');
Route::post('/contacto', [ContactoController::class, 'enviar'])->name('contacto.enviar');

Route::middleware('auth')->group(function () {
    Route::post('/excursiones/{excursion}/reservar', [ReservaController::class, 'store'])->name('reservas.crear');
    Route::get('/mis-reservas', [ReservaController::class, 'index'])->name('reservas.index');
    Route::get('/reservas/{reserva}/confirmacion', [ReservaController::class, 'confirmacion'])->name('reservas.confirmacion');
    Route::patch('/mis-reservas/{reserva}/cancelar', [ReservaController::class, 'cancel'])->name('reservas.cancelar');
    Route::get('/reservas/{reserva}/comprobante', [ComprobanteController::class, 'show'])->name('reservas.comprobante');
    Route::post('/reservas/{reserva}/resena', [ResenaController::class, 'store'])->name('reservas.resena');
    Route::post('/excursiones/{excursion}/favorito', [FavoritoController::class, 'toggle'])->name('favoritos.toggle');
    Route::get('/favoritos', [FavoritoController::class, 'index'])->name('favoritos.index');
});

Route::prefix('administracion')->name('admin.')->middleware(['auth'])->group(function () {
    Route::get('/', [AdministracionController::class, 'index'])->name('inicio');
    Route::get('/mensajes', [ContactoController::class, 'index'])->name('mensajes');
    Route::patch('/mensajes/{mensaje}/leido', [ContactoController::class, 'marcarLeido'])->name('mensajes.leido');
    Route::get('/reservas/exportar', [AdministracionController::class, 'exportar'])->name('reservas.exportar');
    Route::get('/excursiones/crear', [AdministracionController::class, 'create'])->name('excursiones.crear');
    Route::post('/excursiones', [AdministracionController::class, 'store'])->name('excursiones.guardar');
    Route::get('/excursiones/{excursion}/editar', [AdministracionController::class, 'edit'])->name('excursiones.editar');
    Route::put('/excursiones/{excursion}', [AdministracionController::class, 'update'])->name('excursiones.actualizar');
    Route::delete('/excursiones/{excursion}', [AdministracionController::class, 'destroy'])->name('excursiones.eliminar');
    Route::patch('/reservas/{reserva}/estado', [AdministracionController::class, 'updateBooking'])->name('reservas.estado');
});
require __DIR__.'/auth.php';
Route::get('/dashboard', fn () => redirect()->route('inicio'))->middleware('auth')->name('dashboard');