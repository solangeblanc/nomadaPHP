<?php
namespace App\Mail;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
class ReservaConfirmada extends Mailable {
 use Queueable, SerializesModels;
 public function __construct(public Reserva $reserva) {}
 public function build() {
  $this->reserva->load(['usuario','excursion.destino']);
  $pdf=Pdf::loadView('reservas.comprobante',['reserva'=>$this->reserva])->output();
  return $this->subject(__('Tu reserva en Nómada: :codigo', ['codigo' => $this->reserva->codigo]))
   ->view('emails.reserva-confirmada')
   ->attachData($pdf,'comprobante-'.$this->reserva->codigo.'.pdf',['mime'=>'application/pdf']);
 }
}