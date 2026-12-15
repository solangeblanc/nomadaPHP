@extends('layouts.nomada')
@section('titulo', __('Mis favoritos').' | Nómada')
@section('contenido')
<div class="max-w-6xl mx-auto px-5 py-12">
    <p class="text-[#b77a42] uppercase tracking-widest text-xs font-bold">{{ __('Tu lista') }}</p>
    <h1 class="serif text-4xl mt-2">{{ __('Mis favoritos') }}</h1>

    @if($favoritos->isEmpty())
        <p class="mt-6 text-slate-600">{{ __('Todavía no guardaste ninguna excursión. Tocá el corazón en una experiencia para verla acá.') }}</p>
        <a href="{{ route('inicio') }}" class="inline-block mt-6 bg-[#102a35] text-white px-6 py-3 rounded-full font-bold">{{ __('Explorar experiencias') }}</a>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            @foreach($favoritos as $f)
                @php $e = $f->excursion; @endphp
                <article class="bg-white rounded-2xl overflow-hidden shadow-sm border border-[#e8e3da]">
                    <div class="h-40 {{ $e->imagen ? '' : 'fondo' }}"
                         @if($e->imagen) style="background-image:url('{{ $e->imagen_url }}');background-size:cover;background-position:center" @endif></div>
                    <div class="p-6">
                        <p class="text-xs uppercase tracking-widest text-[#b77a42]">{{ $e->destino->nombre }}</p>
                        <h3 class="serif text-xl mt-2">{{ $e->tituloLocal }}</h3>
                        <p class="font-bold text-lg mt-3">${{ number_format($e->precio,0,',','.') }}</p>
                        <div class="flex justify-between items-center mt-5">
                            <a href="{{ route('excursiones.ver', $e) }}" class="text-sm font-bold text-[#a7652f]">{{ __('Ver detalles') }} →</a>
                            <form method="POST" action="{{ route('favoritos.toggle', $e) }}">
                                @csrf
                                <button type="submit" class="text-sm text-slate-500 hover:text-red-700">{{ __('Quitar de favoritos') }}</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection