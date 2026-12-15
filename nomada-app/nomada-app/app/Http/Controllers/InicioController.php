<?php
namespace App\Http\Controllers;
use App\Models\Excursion;
use Illuminate\Http\Request;
class InicioController extends Controller {
 public function index(Request $request) {
  $consulta=Excursion::with('destino')->where('activo',true);
  if($request->filled('buscar')) $consulta->where('titulo','like','%'.$request->string('buscar').'%');
  if($request->filled('provincia')) $consulta->whereHas('destino',fn($q)=>$q->where('provincia',$request->provincia));
  $excursiones=$consulta->latest()->paginate(9)->withQueryString();
  return view('inicio',compact('excursiones'));
 }
 public function show(Excursion $excursion) {
  abort_unless($excursion->activo,404);
  return view('excursiones.ver', ['excursion'=>$excursion->load('destino')]);
 }
 public function cupos(Request $request, Excursion $excursion) {
  $datos=$request->validate(['fecha'=>'required|date|after_or_equal:today']);
  abort_unless($excursion->activo,404);
  return response()->json(['disponibles'=>$excursion->cuposDisponibles($datos['fecha']),'capacidad'=>$excursion->capacidad]);
 }
}