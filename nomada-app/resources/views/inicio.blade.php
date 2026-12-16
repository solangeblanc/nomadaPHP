@extends('layouts.nomada')
@section('titulo', __('Descubrí Argentina | Nómada'))
@section('contenido')
<section class="relative text-white overflow-hidden" style="background-color:#14231c;background-image:linear-gradient(115deg,rgba(20,35,28,.85) 0%,rgba(45,122,92,.55) 60%,rgba(124,195,143,.25) 100%),url('{{ asset('fotos/hero.jpg') }}');background-size:cover;background-position:center">
    <div class="max-w-7xl mx-auto px-5 py-28 md:py-40 reveal">
        <p class="uppercase tracking-[.3em] text-[#b5f0c0] text-xs font-bold">{{ __('Viajes con identidad') }}</p>
        <h1 class="serif text-5xl md:text-7xl max-w-3xl mt-5 leading-tight">{{ __('Hay lugares que se quedan con vos.') }}</h1>
        <p class="text-slate-200 mt-6 max-w-xl text-lg">{{ __('Encontrá excursiones seleccionadas y viví Argentina a tu manera.') }}</p>
        <a href="#experiencias" style="background-color:#b5f0c0 !important;color:#14231c !important" class="inline-block mt-9 px-7 py-3 rounded-full font-bold hover:brightness-95 transition">{{ __('Explorar experiencias') }}</a>
    </div>
</section>

<section class="max-w-7xl mx-auto px-5 pt-14">
    <p class="text-xs uppercase tracking-widest text-[#2d7a5c] font-bold">{{ __('Explorá por destino') }}</p>
    <div class="flex flex-wrap gap-3 mt-4">
        @foreach(['Río Negro', 'Salta', 'Mendoza'] as $provincia)
            <a href="{{ route('inicio', ['provincia' => $provincia]).'#experiencias' }}"
               class="rounded-full border border-[#2d7a5c] px-5 py-2 text-sm font-semibold hover:bg-[#2d7a5c] hover:text-white transition">{{ $provincia }}</a>
        @endforeach
    </div>
</section>

<section class="max-w-7xl mx-auto px-5 pt-14">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <div class="flex flex-wrap justify-between items-end gap-4 mb-5">
        <div>
            <p class="text-xs uppercase tracking-widest text-[#2d7a5c] font-bold">{{ __('Mapa de destinos') }}</p>
            <h2 class="serif text-3xl mt-2">{{ __('Encontrá tu próximo destino') }}</h2>
        </div>
        <a href="{{ route('inicio') }}#experiencias" class="text-sm font-bold text-[#a7652f]">{{ __('Ver todas') }} →</a>
    </div>
    <div id="mapa" class="h-96 rounded-3xl border border-[#e8e3da] overflow-hidden"></div>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script>
        (function () {
            const destinos = @json($mapaDestinos);
            const base = @json(route('inicio'));
            const textoVer = @json(__('Ver experiencias'));
            const mapa = L.map('mapa', { scrollWheelZoom: false }).setView([-38.5, -66.5], 4);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap',
                maxZoom: 18
            }).addTo(mapa);

            destinos.forEach(function (d) {
                const link = base + '?provincia=' + encodeURIComponent(d.provincia) + '#experiencias';
                L.marker([d.lat, d.lng]).addTo(mapa).bindPopup(
                    '<strong>' + d.provincia + '</strong><br>' + d.nombre +
                    '<br><a href="' + link + '" style="color:#2d7a5c;font-weight:bold">' + textoVer + ' (' + d.excursiones + ') →</a>'
                );
            });
        })();
    </script>
</section>

<section class="max-w-7xl mx-auto px-5 py-20 grid gap-10 md:grid-cols-3">
    @foreach([
        ['01', __('Guías locales'), __('Conocen cada rincón y comparten historias que no están en los mapas.')],
        ['02', __('Cupos reales'), __('Ves los lugares disponibles para cada fecha antes de reservar.')],
        ['03', __('Todo en un solo lugar'), __('Reserva, comprobante y reseñas desde tu cuenta.')],
    ] as [$numero, $titulo, $texto])
        <div class="reveal">
            <p class="serif text-5xl text-[#2d7a5c]">{{ $numero }}</p>
            <h3 class="serif text-2xl mt-3">{{ $titulo }}</h3>
            <p class="text-slate-600 mt-2">{{ $texto }}</p>
        </div>
    @endforeach
</section>

<section id="experiencias" class="max-w-7xl mx-auto px-5 pb-16">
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

            <button class="rounded-full bg-[#14231c] text-white px-5 py-2">{{ __('Filtrar') }}</button>

            @if(request()->hasAny(['buscar', 'precio_max', 'duracion', 'fecha', 'provincia']))
                <a href="{{ route('inicio') }}" class="text-sm text-[#a7652f] font-semibold px-2">{{ __('Limpiar') }}</a>
            @endif
        </form>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($excursiones as $e)
            <article class="group relative bg-white rounded-2xl overflow-hidden shadow-sm border border-[#e8e3da] transition duration-300 hover:-translate-y-1 hover:shadow-xl reveal"
                     style="animation-delay: {{ $loop->index * 80 }}ms">
                @auth
                    <form method="POST" action="{{ route('favoritos.toggle', $e) }}" class="absolute top-3 right-3 z-20">
                        @csrf
                        <button type="submit" title="{{ in_array($e->id, $favoritosIds) ? __('Quitar de favoritos') : __('Guardar en favoritos') }}"
                                style="background-color:#ffffff !important;color:#a7652f !important"
                                class="rounded-full w-9 h-9 text-lg shadow">{{ in_array($e->id, $favoritosIds) ? '♥' : '♡' }}</button>
                    </form>
                @endauth

                <div class="relative">
                    @include('partials.carrusel', ['imagenes' => $e->galeria, 'alt' => $e->tituloLocal, 'alto' => 'h-48'])
                    <span class="absolute bottom-3 left-3 z-10 rounded-full px-3 py-1 text-xs font-bold shadow"
                          style="background-color:#ffffff !important;color:#14231c !important">{{ $e->destino->provincia }}</span>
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
                        <a href="{{ route('excursiones.ver',$e) }}" class="text-sm font-bold text-[#a7652f] transition-transform hover:translate-x-1 inline-block">{{ __('Ver detalles') }} →</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full text-center py-16">
                <p class="serif text-3xl">{{ __('No encontramos excursiones con esos filtros.') }}</p>
                <p class="text-slate-600 mt-3">{{ __('Probá con otras opciones.') }}</p>
                <a href="{{ route('inicio') }}" class="inline-block mt-6 bg-[#14231c] text-white px-6 py-2 rounded-full">{{ __('Limpiar') }}</a>
            </div>
        @endforelse
    </div>

    <div class="mt-8">{{ $excursiones->links() }}</div>
</section>
@endsection