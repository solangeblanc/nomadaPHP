@extends('layouts.nomada')
@section('titulo', __('Descubrí Argentina | Nómada'))
@section('contenido')
<section class="fondo text-white"><div class="max-w-7xl mx-auto px-5 py-24 md:py-32"><p class="uppercase tracking-[.3em] text-[#e6ae69] text-xs font-bold">{{ __('Viajes con identidad') }}</p><h1 class="serif text-5xl md:text-7xl max-w-3xl mt-5 leading-tight">{{ __('Hay lugares que se quedan con vos.') }}</h1><p class="text-slate-200 mt-6 max-w-xl text-lg">{{ __('Encontrá excursiones seleccionadas y viví Argentina a tu manera.') }}</p><a href="#experiencias" class="inline-block mt-9 bg-[#e6ae69] text-[#102a35] px-7 py-3 rounded-full font-bold">{{ __('Explorar experiencias') }}</a></div></section>

<section id="experiencias" class="max-w-7xl mx-auto px-5 py-16">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-8">
        <div>
            <p class="text-[#b77a42] uppercase tracking-widest text-xs font-bold">{{ __('Elegí tu próxima salida') }}</p>
            <h2 class="serif text-4xl mt-2">{{ __('Experiencias destacadas') }}</h2>
        </div>

        <form method="GET" action="{{ route('inicio') }}" class="flex flex-wrap gap-2 items-center">
            <input name="buscar" value="{{ request('buscar') }}" placeholder="{{ __('Buscar excursión') }}" class="rounded-full border border-slate-300 px-4 py-2 bg-white">

            <select name="precio_max" class="rounded-full border border-slate-300 px-4 py-2 bg-white">
                <option value="">{{ __('Cualquier precio') }}</option>
                <option value="20000" {{ request('precio_max') == '20000' ? 'selected' : '' }}>{{ __('Hasta $20.000') }}</option>
                <option value="35000" {{ request('precio_max') == '35000' ? 'selected' : '' }}>{{ __('Hasta $35.000') }}</option>
                <option value="50000" {{ request('precio_max') == '50000' ? 'selected' : '' }}>{{ __('Hasta $50.000') }}</option>
            </select>

            <select name="duracion" class="rounded-full border border-slate-300 px-4 py-2 bg-white">
                <option value="">{{ __('Cualquier duración') }}</option>
                <option value="corta" {{ request('duracion') === 'corta' ? 'selected' : '' }}>{{ __('Hasta 4 horas') }}</option>
                <option value="media" {{ request('duracion') === 'media' ? 'selected' : '' }}>{{ __('De 5 a 8 horas') }}</option>
                <option value="larga" {{ request('duracion') === 'larga' ? 'selected' : '' }}>{{ __('Más de 8 horas') }}</option>
            </select>

            <input type="date" name="fecha" value="{{ $fecha }}" min="{{ now()->toDateString() }}" title="{{ __('Ver cupos para esta fecha') }}" class="rounded-full border border-slate-300 px-4 py-2 bg-white">

            <button class="rounded-full bg-[#102a35] text-white px-5 py-2">{{ __('Filtrar') }}</button>

            @if(request()->hasAny(['buscar', 'precio_max', 'duracion', 'fecha']))
                <a href="{{ route('inicio') }}" class="text-sm text-[#a7652f] font-semibold px-2">{{ __('Limpiar') }}</a>
            @endif
        </form>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($excursiones as $e)
            <article class="relative bg-white rounded-2xl overflow-hidden shadow-sm border border-[#e8e3da]">
                @auth
                    <form method="POST" action="{{ route('favoritos.toggle', $e) }}" class="absolute top-3 right-3 z-10">
                        @csrf
                        <button type="submit" title="{{ in_array($e->id, $favoritosIds) ? __('Quitar de favoritos') : __('Guardar en favoritos') }}"
                                class="bg-white/90 rounded-full w-9 h-9 text-lg text-[#a7652f] shadow">{{ in_array($e->id, $favoritosIds) ? '♥' : '♡' }}</button>
                    </form>
                @endauth

                <div class="h-48 flex items-end p-5 {{ $e->imagen ? '' : 'fondo' }}"
                     @if($e->imagen) style="background-image:url('{{ $e->imagen_url }}');background-size:cover;background-position:center" @endif>
                    <span class="bg-white/90 text-[#102a35] rounded-full px-3 py-1 text-xs font-bold">{{ $e->destino->provincia }}</span>
                </div>
                <div class="p-6">
                    <p class="text-xs uppercase tracking-widest text-[#b77a42]">{{ $e->destino->nombre }}</p>
                    <h3 class="serif text-2xl mt-2">{{ $e->tituloLocal }}</h3>
                    <p class="text-slate-600 text-sm mt-3 min-h-12">{{ $e->resumenLocal }}</p>

                    @if($e->resenas_count)
                        @php $estrellas = (int) round($e->resenas_avg_calificacion); @endphp
                        <p class="text-sm mt-3">
                            <span class="text-[#e6ae69]">{{ str_repeat('★', $estrellas) }}{{ str_repeat('☆', 5 - $estrellas) }}</span>
                            <span class="text-slate-500">({{ $e->resenas_count }})</span>
                        </p>
                    @else
                        <p class="text-xs text-slate-400 mt-3">{{ __('Sin reseñas todavía') }}</p>
                    @endif

                    @if($fecha)
                        @php $fechaTxt = \Carbon\Carbon::parse($fecha)->format('d/m/Y'); @endphp
                        @if($e->cupos_fecha > 0)
                            <p class="text-sm font-semibold text-[#214b50] mt-3">
                                {{ $e->cupos_fecha === 1
                                    ? __('Quedan :n lugar el :fecha', ['n' => 1, 'fecha' => $fechaTxt])
                                    : __('Quedan :n lugares el :fecha', ['n' => $e->cupos_fecha, 'fecha' => $fechaTxt]) }}
                            </p>
                        @else
                            <p class="text-sm font-semibold text-red-700 mt-3">{{ __('Sin cupo el :fecha', ['fecha' => $fechaTxt]) }}</p>
                        @endif
                    @endif

                    <p class="text-xs text-slate-500 mt-3">◷ {{ __(':n horas', ['n' => $e->duracion_horas]) }}</p>

                    <div class="flex justify-between items-center mt-6">
                        <div>
                            <span class="text-xs text-slate-500">{{ __('Desde') }}</span>
                            <p class="font-bold text-xl">${{ number_format($e->precio,0,',','.') }}</p>
                        </div>
                        <a href="{{ route('excursiones.ver',$e) }}" class="text-sm font-bold text-[#a7652f]">{{ __('Ver detalles') }} →</a>
                    </div>
                </div>
            </article>
        @empty
            <p class="col-span-full text-center text-slate-600 py-10">{{ __('No encontramos excursiones con esos filtros. Probá con otras opciones.') }}</p>
        @endforelse
    </div>

    <div class="mt-8">{{ $excursiones->links() }}</div>
</section>
@endsection