@extends('layouts.nomada')
@section('titulo', __('Contacto | Nómada'))
@section('contenido')
<div class="max-w-3xl mx-auto px-5 py-12">
    <p class="text-[#b77a42] uppercase tracking-widest text-xs font-bold">{{ __('Contacto') }}</p>
    <h1 class="serif text-4xl mt-2">{{ __('Hablemos') }}</h1>
    <p class="text-slate-600 mt-3">{{ __('Escribinos y te respondemos pronto.') }}</p>

    <form method="POST" action="{{ route('contacto.enviar') }}" class="bg-white border border-[#e8e3da] rounded-2xl p-7 mt-8 space-y-5">
        @csrf
        <label class="block text-sm font-bold">{{ __('Nombre') }}
            <input name="nombre" value="{{ old('nombre') }}" required maxlength="100" class="block w-full border rounded-xl p-3 mt-2">
        </label>
        <label class="block text-sm font-bold">{{ __('Email') }}
            <input type="email" name="email" value="{{ old('email') }}" required maxlength="150" class="block w-full border rounded-xl p-3 mt-2">
        </label>
        <label class="block text-sm font-bold">{{ __('Asunto') }}
            <input name="asunto" value="{{ old('asunto') }}" required maxlength="150" class="block w-full border rounded-xl p-3 mt-2">
        </label>
        <label class="block text-sm font-bold">{{ __('Mensaje') }}
            <textarea name="mensaje" required rows="6" maxlength="2000" class="block w-full border rounded-xl p-3 mt-2">{{ old('mensaje') }}</textarea>
        </label>
        <button class="bg-[#102a35] text-white rounded-full px-7 py-3 font-bold">{{ __('Enviar mensaje') }}</button>
    </form>
</div>
@endsection