<?php
namespace App\Http\Controllers;
use App\Models\Mensaje;
use Illuminate\Http\Request;
class ContactoController extends Controller {
 public function show() {
  return view('contacto');
 }
 public function enviar(Request $request) {
  $datos = $request->validate([
   'nombre' => 'required|string|max:100',
   'email' => 'required|email|max:150',
   'asunto' => 'required|string|max:150',
   'mensaje' => 'required|string|max:2000',
  ]);
  Mensaje::create($datos);
  return back()->with('exito', __('¡Gracias! Recibimos tu mensaje y te respondemos pronto.'));
 }
 public function index() {
  abort_unless(auth()->user()?->esAdministrador(), 403, 'Acceso exclusivo para administración.');
  $mensajes = Mensaje::latest()->paginate(20);
  return view('admin.mensajes', compact('mensajes'));
 }
 public function marcarLeido(Mensaje $mensaje) {
  abort_unless(auth()->user()?->esAdministrador(), 403, 'Acceso exclusivo para administración.');
  $mensaje->update(['leido' => true]);
  return back()->with('exito', 'Mensaje marcado como leído.');
 }
}