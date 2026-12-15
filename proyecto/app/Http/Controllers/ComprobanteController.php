<?php
namespace App\Http\Controllers;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
class ComprobanteController extends Controller {
 public function show(Request $request, Reserva $reserva) {
  abort_unless($reserva->usuario_id===$request->user()->id || $request->user()->esAdministrador(),403);
  $reserva->load(['usuario','excursion.destino']);
  return Pdf::loadView('reservas.comprobante',compact('reserva'))->download('comprobante-'.$reserva->codigo.'.pdf');
 }
}
