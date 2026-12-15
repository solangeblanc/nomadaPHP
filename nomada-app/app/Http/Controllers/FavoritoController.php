<?php
namespace App\Http\Controllers;
use App\Models\Excursion;
use App\Models\Favorito;
use Illuminate\Http\Request;
class FavoritoController extends Controller {
 public function toggle(Request $request, Excursion $excursion) {
  $filtro = ['usuario_id' => $request->user()->id, 'excursion_id' => $excursion->id];
  $existente = Favorito::where($filtro)->first();
  if ($existente) {
   $existente->delete();
  } else {
   abort_unless($excursion->activo, 404);
   Favorito::create($filtro);
  }
  return back();
 }
 public function index(Request $request) {
  $favoritos = Favorito::with('excursion.destino')->where('usuario_id', $request->user()->id)->latest()->get();
  return view('favoritos.index', compact('favoritos'));
 }
}