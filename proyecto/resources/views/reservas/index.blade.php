@extends('layouts.nomada')
@section('titulo', __('Mis reservas').' | Nómada')
@section('contenido')
<div class="max-w-6xl mx-auto px-5 py-12">
    <p class="text-[#b77a42] uppercase tracking-widest text-xs font-bold">{{ __('Tu cuenta') }}</p>
    <h1 class="serif text-4xl mt-2">{{ __('Mis reservas') }}</h1>

    @if($reservas->isEmpty())
        <div class="text-center py-16 mt-8 bg-white rounded-3xl border border-[#e8e3da]">
            <p class="serif text-3xl">{{ __('Todavía no tenés reservas.') }}</p>
            <p class="text-slate-600 mt-3">{{ __('Cuando reserves una experiencia, va a aparecer acá.') }}</p>
            <a href="{{ route('inicio') }}" class="inline-block mt-6 bg-[#14231c] text-white px-6 py-3 rounded-full font-bold">{{ __('Explorar experiencias') }}</a>
        </div>
    @else
        <div class="grid md:grid-cols-2 gap-6 mt-8">
            @foreach($reservas as $r)
                @php
                    $foto = $r->excursion->galeria[0] ?? null;
                    $futura = $r->fecha->isFuture();
                    $claseEstado = match ($r->estado) {
                        'confirmada' => 'bg-[#b5f0c0] text-[#14231c]',
                        'cancelada' => 'bg-red-100 text-red-900',
                        default => 'bg-amber-100 text-amber-900',
                    };
                @endphp
                <article class="bg-white border border-[#e8e3da] rounded-2xl overflow-hidden shadow-sm flex transition hover:shadow-lg">
                    <div class="w-36 shrink-0 {{ $foto ? '' : 'fondo' }}"
                         @if($foto) style="background-image:url('{{ $foto }}');background-size:cover;background-position:center" @endif></div>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex justify-between gap-3 items-start">
                            <p class="text-xs uppercase tracking-widest text-slate-500">{{ $r->codigo }}</p>
                            <span class="text-xs font-bold rounded-full px-3 py-1 {{ $claseEstado }}">{{ __($r->estado) }}</span>
                        </div>

                        <h3 class="serif text-xl mt-2 leading-snug">{{ $r->excursion->tituloLocal }}</h3>

                        <p class="text-sm text-slate-600 mt-3">{{ __('Fecha') }}: <span class="font-semibold text-[#14231c]">{{ $r->fecha->format('d/m/Y') }}</span></p>
                        <p class="text-sm text-slate-600">{{ __('Personas') }}: <span class="font-semibold text-[#14231c]">{{ $r->personas }}</span></p>
                        <p class="text-sm text-slate-600">{{ __('Total') }}: <span class="font-semibold text-[#14231c]">${{ number_format($r->importe_total, 0, ',', '.') }}</span></p>

                        <div class="flex flex-wrap items-center gap-4 mt-auto pt-4 text-sm">
                            <a href="{{ route('reservas.comprobante', $r) }}" class="font-bold text-[#2d7a5c] hover:underline">{{ __('Comprobante') }}</a>
                            @if($r->estado === 'confirmada' && $futura)
                                <form method="POST" action="{{ route('reservas.cancelar', $r) }}" onsubmit="return confirm('{{ __('¿Seguro que querés cancelar esta reserva?') }}')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="font-bold text-red-700 hover:underline">{{ __('Cancelar') }}</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">{{ $reservas->links() }}</div>
    @endif
</div>
@endsection