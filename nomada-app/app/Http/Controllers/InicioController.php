<?php
namespace App\Http\Controllers;
use App\Models\Excursion;
use App\Models\Destino;
use App\Models\Favorito;
use App\Models\Reserva;
use App\Models\Resena;
use Illuminate\Http\Request;
class InicioController extends Controller {
 public function index(Request $request) {
  $request->validate(['fecha' => 'nullable|date|after_or_equal:today']);
  $consulta = Excursion::with(['destino', 'imagenes'])->withAvg('resenas', 'calificacion')->withCount('resenas')->where('activo', true);
  if ($request->filled('buscar')) $consulta->where('titulo', 'like', '%'.$request->string('buscar').'%');
  if ($request->filled('precio_max')) $consulta->where('precio', '<=', (int) $request->precio_max);
  if ($request->input('duracion') === 'corta') $consulta->where('duracion_horas', '<=', 4);
  if ($request->input('duracion') === 'media') $consulta->whereBetween('duracion_horas', [5, 8]);
  if ($request->input('duracion') === 'larga') $consulta->where('duracion_horas', '>', 8);
  if ($request->filled('provincia')) $consulta->whereHas('destino', fn ($q) => $q->where('provincia', $request->provincia));
  $excursiones = $consulta->latest()->paginate(9)->withQueryString();
  $fecha = $request->input('fecha');
  if ($fecha) $excursiones->getCollection()->transform(function ($e) use ($fecha) { $e->cupos_fecha = $e->cuposDisponibles($fecha); return $e; });
  $favoritosIds = auth()->check() ? Favorito::where('usuario_id', auth()->id())->pluck('excursion_id')->all() : [];
  $mapaDestinos = Destino::where('activo', true)->whereNotNull('latitud')->get()
   ->groupBy('provincia')
   ->map(function ($grupo) {
    $primero = $grupo->first();
    return [
     'provincia' => $primero->provincia,
     'nombre' => $grupo->pluck('nombre')->implode(' · '),
     'lat' => (float) $primero->latitud,
     'lng' => (float) $primero->longitud,
     'excursiones' => Excursion::where('activo', true)->whereHas('destino', fn ($q) => $q->where('provincia', $primero->provincia))->count(),
    ];
   })->values();
  return view('inicio', compact('excursiones', 'fecha', 'favoritosIds', 'mapaDestinos'));
 }
 public function show(Excursion $excursion) {
  abort_unless($excursion->activo, 404);
  $excursion->load(['destino', 'imagenes']);
  $resenas = $excursion->resenas()->with('usuario')->latest()->get();
  $promedio = $resenas->count() ? round($resenas->avg('calificacion'), 1) : null;
  $reservaParaResenar = auth()->check() ? Reserva::where('usuario_id', auth()->id())
   ->where('excursion_id', $excursion->id)
   ->where('estado', 'confirmada')
   ->whereDate('fecha', '<', now()->toDateString())
   ->whereNotIn('id', Resena::select('reserva_id'))
   ->first() : null;
  $esFavorito = auth()->check() && Favorito::where('usuario_id', auth()->id())->where('excursion_id', $excursion->id)->exists();
  return view('excursiones.ver', ['excursion' => $excursion, 'resenas' => $resenas, 'promedio' => $promedio, 'reservaParaResenar' => $reservaParaResenar, 'esFavorito' => $esFavorito]);
 }
 public function cupos(Request $request, Excursion $excursion) {
  $datos = $request->validate(['fecha' => 'required|date|after_or_equal:today']);
  abort_unless($excursion->activo, 404);
  return response()->json(['disponibles' => $excursion->cuposDisponibles($datos['fecha']), 'capacidad' => $excursion->capacidad]);
 }
}