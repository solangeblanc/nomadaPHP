<?php
namespace App\Http\Controllers;
use App\Models\Excursion;
use App\Models\Destino;
use App\Models\Reserva;
use App\Models\Resena;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
class AdministracionController extends Controller {
 private function admin(): void {
  abort_unless(auth()->user()?->esAdministrador(), 403, 'Acceso exclusivo para administración.');
 }
 public function index() {
  $this->admin();

  $totalReservas = Reserva::count();
  $totalExcursiones = Excursion::count();
  $cantConfirmadas = Reserva::where('estado', 'confirmada')->count();
  $canceladas = Reserva::where('estado', 'cancelada')->count();
  $ingresos = (float) Reserva::where('estado', 'confirmada')->sum('importe_total');
  $ticketPromedio = $cantConfirmadas ? round($ingresos / $cantConfirmadas) : 0;

  $calificacion = Resena::avg('calificacion');
  $calificacion = $calificacion ? round($calificacion, 1) : null;

  $porExcursion = Excursion::leftJoin('reservas', function ($j) {
      $j->on('reservas.excursion_id', '=', 'excursiones.id')->where('reservas.estado', '=', 'confirmada');
    })
    ->selectRaw('excursiones.titulo as titulo, COUNT(reservas.id) as cantidad, COALESCE(SUM(reservas.personas),0) as personas, COALESCE(SUM(reservas.importe_total),0) as ingresos')
    ->groupBy('excursiones.id', 'excursiones.titulo')
    ->orderByDesc('ingresos')
    ->limit(8)
    ->get();

  $meses = collect(range(5, 0))->map(fn ($i) => now()->subMonths($i)->startOfMonth());
  $labelsMes = $meses->map(fn ($m) => $m->format('m/Y'))->values();
  $valoresMes = $meses->map(fn ($m) => (float) Reserva::where('estado', 'confirmada')
      ->whereBetween('created_at', [$m->copy()->startOfMonth(), $m->copy()->endOfMonth()])
      ->sum('importe_total'))->values();
  $maxMes = max($valoresMes->max(), 1);

  $reservas = Reserva::with(['usuario', 'excursion'])->latest()->paginate(12);

  return view('admin.inicio', compact(
    'totalReservas', 'totalExcursiones', 'cantConfirmadas', 'canceladas', 'ingresos',
    'ticketPromedio', 'calificacion', 'porExcursion', 'labelsMes', 'valoresMes', 'maxMes', 'reservas'
  ));
 }
 public function exportar() {
  $this->admin();
  $reservas = Reserva::with(['usuario', 'excursion'])->latest()->get();
  $nombre = 'reservas-'.now()->format('Y-m-d').'.csv';

  return response()->streamDownload(function () use ($reservas) {
   $salida = fopen('php://output', 'w');
   fwrite($salida, "\xEF\xBB\xBF");
   fputcsv($salida, ['Código', 'Cliente', 'Email', 'Excursión', 'Fecha', 'Personas', 'Importe (ARS)', 'Estado', 'Creada'], ';');
   foreach ($reservas as $r) {
    fputcsv($salida, [
     $r->codigo,
     $r->usuario->name,
     $r->usuario->email,
     $r->excursion->titulo,
     $r->fecha->format('d/m/Y'),
     $r->personas,
     number_format($r->importe_total, 2, ',', ''),
     $r->estado,
     $r->created_at->format('d/m/Y H:i'),
    ], ';');
   }
   fclose($salida);
  }, $nombre, ['Content-Type' => 'text/csv; charset=UTF-8']);
 }
 public function create() {
  $this->admin();
  $destinos = Destino::where('activo', true)->orderBy('nombre')->get();
  return view('admin.formulario', compact('destinos'));
 }
 public function store(Request $r) {
  $this->admin();
  $d = $this->validar($r);
  $d['slug'] = Str::slug($d['titulo']).'-'.Str::lower(Str::random(4));
  $ruta = $this->guardarImagen($r);
  if ($ruta) $d['imagen'] = $ruta;
  Excursion::create($d);
  return redirect()->route('admin.inicio')->with('exito', 'Excursión creada.');
 }
 public function edit(Excursion $excursion) {
  $this->admin();
  $destinos = Destino::where('activo', true)->orderBy('nombre')->get();
  return view('admin.formulario', compact('excursion', 'destinos'));
 }
 public function update(Request $r, Excursion $excursion) {
  $this->admin();
  $d = $this->validar($r);
  $ruta = $this->guardarImagen($r);
  if ($ruta) {
   if ($excursion->imagen) Storage::disk('public')->delete($excursion->imagen);
   $d['imagen'] = $ruta;
  }
  $excursion->update($d);
  return redirect()->route('admin.inicio')->with('exito', 'Excursión actualizada.');
 }
 public function destroy(Excursion $excursion) {
  $this->admin();
  if ($excursion->reservas()->exists()) $excursion->update(['activo' => false]);
  else $excursion->delete();
  return back()->with('exito', 'Excursión desactivada o eliminada.');
 }
 public function updateBooking(Request $r, Reserva $reserva) {
  $this->admin();
  $d = $r->validate(['estado' => 'required|in:confirmada,cancelada,pendiente']);
  $reserva->update($d);
  return back()->with('exito', 'Estado de reserva actualizado.');
 }
 private function guardarImagen(Request $r): ?string {
  return $r->hasFile('imagen') ? $r->file('imagen')->store('excursiones', 'public') : null;
 }
 private function validar(Request $r): array {
  $datos = $r->validate([
   'destino_id' => 'required|exists:destinos,id',
   'titulo' => 'required|string|max:150',
   'resumen' => 'required|string|max:255',
   'descripcion' => 'required|string',
   'titulo_en' => 'nullable|string|max:150',
   'resumen_en' => 'nullable|string|max:255',
   'descripcion_en' => 'nullable|string',
   'precio' => 'required|numeric|min:0',
   'capacidad' => 'required|integer|min:1|max:500',
   'duracion_horas' => 'required|integer|min:1|max:72',
   'activo' => 'nullable|boolean',
   'imagen' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
   'incluye' => 'nullable|array',
   'incluye.*' => 'in:transporte,comida,guia,seguro,entradas,equipo',
  ]);
  unset($datos['imagen']);
  return $datos + ['activo' => $r->boolean('activo'), 'incluye' => $r->input('incluye', [])];
 }
}