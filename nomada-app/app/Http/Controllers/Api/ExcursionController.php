<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Excursion;
use App\Models\Reserva;
use Illuminate\Http\Request;
class ExcursionController extends Controller {
 public function index() { return Excursion::with('destino')->where('activo',true)->paginate(15); }
 public function show(Excursion $excursion) { return $excursion->load('destino'); }
 public function bookings(Request $request) { return Reserva::with('excursion.destino')->where('usuario_id',$request->user()->id)->latest()->paginate(15); }
}
