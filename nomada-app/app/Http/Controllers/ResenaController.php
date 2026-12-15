<?php
namespace App\Http\Controllers;
use App\Models\Reserva;
use App\Models\Resena;
use Illuminate\Http\Request;
class ResenaController extends Controller {
 public function store(Request $request, Reserva $reserva) {
  abort_unless($reserva->usuario_id===$request->user()->id,403);
  abort_unless($reserva->estado==='confirmada' && $reserva->fecha->isPast(),403);
  if(Resena::where('reserva_id',$reserva->id)->exists()) return back()->with('exito','Ya dejaste una reseña para esta reserva.');
  $datos=$request->validate(['calificacion'=>'required|integer|min:1|max:5','comentario'=>'nullable|string|max:500']);
  Resena::create(['usuario_id'=>$request->user()->id,'excursion_id'=>$reserva->excursion_id,'reserva_id'=>$reserva->id,'calificacion'=>$datos['calificacion'],'comentario'=>$datos['comentario'] ?? null]);
  return back()->with('exito','¡Gracias por tu reseña!');
 }
}