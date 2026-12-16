<?php
namespace App\Http\Controllers;
use App\Mail\ReservaConfirmada;
use App\Models\Reserva;
use App\Models\Excursion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class ReservaController extends Controller {
 public function index(Request $request) {
  $reservas = Reserva::with(['excursion.destino', 'excursion.imagenes'])->where('usuario_id', $request->user()->id)->latest()->paginate(10);
  return view('reservas.index', compact('reservas'));
 }
 public function store(Request $request, Excursion $excursion) {
  $datos = $request->validate(['fecha' => 'required|date|after_or_equal:today', 'personas' => 'required|integer|min:1|max:10']);
  abort_unless($excursion->activo, 404);
  $reserva = DB::transaction(function () use ($request, $excursion, $datos) {
   $bloqueada = Excursion::whereKey($excursion->id)->lockForUpdate()->firstOrFail();
   $ocupados = (int) Reserva::where('excursion_id', $bloqueada->id)->whereDate('fecha', $datos['fecha'])->where('estado', 'confirmada')->sum('personas');
   if ($ocupados + $datos['personas'] > $bloqueada->capacidad) throw \Illuminate\Validation\ValidationException::withMessages(['personas' => 'No hay cupos suficientes para esa fecha.']);
   return Reserva::create(['usuario_id' => $request->user()->id, 'excursion_id' => $bloqueada->id, 'fecha' => $datos['fecha'], 'personas' => $datos['personas'], 'importe_total' => $bloqueada->precio * $datos['personas'], 'estado' => 'confirmada', 'codigo' => Str::upper(Str::random(10))]);
  });
  try {
   Mail::to($request->user()->email)->send(new ReservaConfirmada($reserva));
  } catch (\Throwable $e) {
   report($e);
  }
  return redirect()->route('reservas.confirmacion', $reserva);
 }
 public function confirmacion(Request $request, Reserva $reserva) {
  abort_unless($reserva->usuario_id === $request->user()->id, 403);
  $reserva->load(['excursion.destino', 'excursion.imagenes']);
  return view('reservas.confirmacion', compact('reserva'));
 }
 public function cancel(Request $request, Reserva $reserva) {
  abort_unless($reserva->usuario_id === $request->user()->id, 403);
  if ($reserva->estado === 'confirmada' && $reserva->fecha->isFuture()) $reserva->update(['estado' => 'cancelada']);
  return back()->with('exito', 'Se actualizó el estado de tu reserva.');
 }
}