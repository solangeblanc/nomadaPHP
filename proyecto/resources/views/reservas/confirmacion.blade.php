@extends('layouts.nomada')
@section('titulo', __('Reserva confirmada').' | Nómada')
@section('contenido')
<div class="max-w-2xl mx-auto px-5 py-16 text-center reveal">
    <div class="mx-auto w-20 h-20 rounded-full bg-[#b5f0c0] flex items-center justify-center text-4xl text-[#14231c] shadow-lg">✓</div>
    <h1 class="serif text-4xl mt-6">{{ __('¡Tu reserva está confirmada!') }}</h1>
    <p class="text-slate-600 mt-3">{{ __('Te enviamos el comprobante por email.') }}</p>

    <div class="mt-10 bg-white border border-[#e8e3da] rounded-3xl p-8 text-left shadow-sm">
        <p class="text-xs uppercase tracking-widest text-slate-500">{{ __('Código de reserva') }}</p>
        <p class="text-3xl font-bold tracking-widest mt-2 text-[#2d7a5c]">{{ $reserva->codigo }}</p>
        <div class="h-px bg-slate-200 my-6"></div>
        <dl class="grid grid-cols-2 gap-5 text-sm">
            <div class="col-span-2">
                <dt class="text-slate-500">{{ __('Experiencia') }}</dt>
                <dd class="font-semibold text-base">{{ $reserva->excursion->tituloLocal }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">{{ __('Fecha') }}</dt>
                <dd class="font-semibold">{{ $reserva->fecha->format('d/m/Y') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">{{ __('Personas') }}</dt>
                <dd class="font-semibold">{{ $reserva->personas }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">{{ __('Total') }}</dt>
                <dd class="font-semibold">${{ number_format($reserva->importe_total, 0, ',', '.') }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">{{ __('Estado') }}</dt>
                <dd class="font-semibold">{{ __($reserva->estado) }}</dd>
            </div>
        </dl>
    </div>

    <div class="flex flex-wrap justify-center gap-3 mt-8">
        <a href="{{ route('reservas.comprobante', $reserva) }}" class="bg-[#14231c] text-white px-6 py-3 rounded-full font-bold">{{ __('Descargar comprobante') }}</a>
        <a href="{{ route('reservas.index') }}" class="border border-[#2d7a5c] text-[#2d7a5c] px-6 py-3 rounded-full font-bold hover:bg-[#2d7a5c] hover:text-white transition">{{ __('Ver mis reservas') }}</a>
    </div>
</div>
@endsection