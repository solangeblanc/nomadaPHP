@extends('layouts.nomada')
@section('titulo','Recuperar contraseña | Nómada')
@section('contenido')
<div class="max-w-md mx-auto px-5 py-16"><div class="bg-white border rounded-3xl p-8"><h1 class="serif text-3xl mb-4">Recuperar contraseña</h1><p class="text-sm text-slate-600 mb-6">Ingresá tu correo y te enviaremos instrucciones para restablecerla. Para que funcione, primero configurá el servicio de correo en el archivo .env.</p><form method="POST" action="{{ route('password.email') }}" class="space-y-4">@csrf<label class="block text-sm font-bold">Correo electrónico<input type="email" name="email" required class="block w-full border rounded-xl p-3 mt-2"></label><button class="bg-[#102a35] text-white rounded-full px-6 py-3">Enviar instrucciones</button></form></div></div>
@endsection
