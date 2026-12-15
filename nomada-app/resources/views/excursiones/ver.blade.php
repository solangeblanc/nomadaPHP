@extends('layouts.nomada')
@section('titulo', $excursion->tituloLocal.' | Nómada')
@section('contenido')
@php
    $incluyeItems = [
        'transporte' => ['🚐', __('Transporte')],
        'comida' => ['🍽️', __('Comida')],
        'guia' => ['🧭', __('Guía local')],
        'seguro' => ['🛡️', __('Seguro')],
        'entradas' => ['🎟️', __('Entradas')],
        'equipo' => ['🎒', __('Equipo')],
    ];
    $incluyeSeleccionados = $excursion->incluye ?? [];
@endphp
<div class="max-w-6xl mx-auto px-5 py-12 pb-28">
    <a href="{{ route('inicio') }}" class="text-[#a7652f] font-semibold">{{ __('← Volver a experiencias') }}</a>

    <div class="grid lg:grid-cols-5 gap-10 mt-6">
        <div class="lg:col-span-3">
            <div class="rounded-3xl h-72 md:h-96 overflow-hidden {{ $excursion->imagen ? '' : 'fondo' }}">
                @if($excursion->imagen)
                    <img src="{{ $excursion->imagen_url }}" alt="{{ $excursion->tituloLocal }}" class="w-full h-full object-cover">
                @endif
            </div>

            <p class="uppercase tracking-widest text-[#b77a42] text-xs font-bold mt-8">{{ $excursion->destino->nombre }} · {{ $excursion->destino->provincia }}</p>
            <h1 class="serif text-5xl mt-3">{{ $excursion->tituloLocal }}</h1>
            <p class="text-slate-600 text-lg mt-6">{{ $excursion->descripcionLocal }}</p>

            <div class="flex gap-8 mt-8 text-sm">
                <span>◷ {{ __(':n horas', ['n' => $excursion->duracion_horas]) }}</span>
                <span>♧ {{ __('Hasta :n personas', ['n' => $excursion->capacidad]) }}</span>
            </div>

            @if(count($incluyeSeleccionados))
                <div class="mt-10">
                    <h2 class="serif text-2xl mb-4">{{ __('Qué incluye') }}</h2>
                    <ul class="grid sm:grid-cols-2 gap-3">
                        @foreach($incluyeItems as $clave => [$icono, $nombre])
                            @if(in_array($clave, $incluyeSeleccionados))
                                <li class="flex items-center gap-3 bg-white border border-[#e8e3da] rounded-xl px-4 py-3">
                                    <span class="text-xl">{{ $icono }}</span>
                                    <span class="font-semibold text-sm">{{ $nombre }}</span>
                                </li>
                            @endif
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $lugar = urlencode($excursion->destino->nombre.', '.$excursion->destino->provincia.', Argentina');
                $textoCompartir = $excursion->tituloLocal.' - '.url()->current();
            @endphp

            <div class="flex flex-wrap gap-3 mt-8">
                <a href="https://www.google.com/maps/search/?api=1&query={{ $lugar }}" target="_blank" rel="noopener"
                   class="border border-[#102a35] text-[#102a35] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#102a35] hover:text-white">
                    {{ __('Ver en mapa') }}
                </a>
                <a href="https://wa.me/?text={{ urlencode($textoCompartir) }}" target="_blank" rel="noopener"
                   class="border border-[#102a35] text-[#102a35] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#102a35] hover:text-white">
                    {{ __('Compartir por WhatsApp') }}
                </a>
                <button type="button" id="copiar-link"
                        class="border border-[#102a35] text-[#102a35] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#102a35] hover:text-white">
                    {{ __('Copiar link') }}
                </button>
                @auth
                    <form method="POST" action="{{ route('favoritos.toggle', $excursion) }}">
                        @csrf
                        <button type="submit"
                                class="border border-[#a7652f] text-[#a7652f] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#a7652f] hover:text-white">
                            {{ $esFavorito ? '♥ '.__('Quitar de favoritos') : '♡ '.__('Guardar en favoritos') }}
                        </button>
                    </form>
                @endauth
            </div>
        </div>

        <aside id="reserva" class="lg:col-span-2">
            <div class="bg-white border border-[#e8e3da] rounded-3xl p-7 shadow-sm sticky top-6">
                <p class="text-sm text-slate-500">{{ __('Precio por persona') }}</p>
                <p class="text-4xl font-bold mt-1">${{ number_format($excursion->precio,0,',','.') }}</p>
                <div class="h-px bg-slate-200 my-6"></div>

                @auth
                    <form method="POST" action="{{ route('reservas.crear',$excursion) }}" class="space-y-4">
                        @csrf
                        <label class="block text-sm font-semibold">{{ __('Fecha de la excursión') }}
                            <input type="date" id="fecha" name="fecha" min="{{ now()->toDateString() }}" required class="block w-full mt-2 border rounded-xl p-3">
                        </label>
                        <p id="cupos-info" class="text-sm font-semibold text-[#214b50] min-h-5"></p>
                        <label class="block text-sm font-semibold">{{ __('Cantidad de personas') }}
                            <input type="number" id="personas" name="personas" min="1" max="10" value="1" required class="block w-full mt-2 border rounded-xl p-3">
                        </label>
                        <button id="boton-reservar" class="w-full bg-[#102a35] text-white rounded-full py-3 font-bold disabled:opacity-40 disabled:cursor-not-allowed">{{ __('Confirmar reserva') }}</button>
                    </form>
                @else
                    <p class="text-sm text-slate-600">{{ __('Ingresá o creá una cuenta para reservar esta experiencia.') }}</p>
                    <a href="{{ route('login') }}" class="block text-center mt-5 bg-[#102a35] text-white rounded-full py-3 font-bold">{{ __('Ingresar para reservar') }}</a>
                @endauth

                <p class="text-xs text-slate-500 mt-5">{{ __('La reserva queda confirmada al completar el formulario. No se realizan cobros en línea en esta demo.') }}</p>
            </div>
        </aside>
    </div>
</div>

<div id="barra-reserva" class="fixed bottom-0 inset-x-0 z-40 bg-[#102a35] text-white px-5 py-3 flex items-center justify-between gap-4 shadow-2xl translate-y-full transition-transform duration-300">
    <div>
        <p class="text-xs text-slate-300">{{ __('Precio por persona') }}</p>
        <p class="font-bold text-lg">${{ number_format($excursion->precio,0,',','.') }}</p>
    </div>
    <a href="#reserva" class="bg-[#e6ae69] text-[#102a35] px-6 py-2 rounded-full font-bold">{{ __('Reservar') }}</a>
</div>

<section class="max-w-6xl mx-auto px-5 pb-16">
    <h2 class="serif text-3xl">{{ __('Reseñas') }}</h2>

    @if($promedio)
        <p class="mt-3 text-lg">
            <span class="text-[#e6ae69] text-2xl">{{ str_repeat('★', (int) round($promedio)) }}{{ str_repeat('☆', 5 - (int) round($promedio)) }}</span>
            {{ __(':promedio de 5 · :cantidad reseña(s)', ['promedio' => $promedio, 'cantidad' => $resenas->count()]) }}
        </p>
    @else
        <p class="mt-3 text-slate-600">{{ __('Todavía no hay reseñas para esta experiencia.') }}</p>
    @endif

    @if($reservaParaResenar)
        <form method="POST" action="{{ route('reservas.resena', $reservaParaResenar) }}" class="bg-white border border-[#e8e3da] rounded-2xl p-6 mt-6 space-y-4 max-w-xl">
            @csrf
            <p class="font-semibold">{{ __('¿Cómo fue tu experiencia?') }}</p>
            <select name="calificacion" required class="block w-full border rounded-xl p-3">
                <option value="5">{{ __('5 - Excelente') }}</option>
                <option value="4">{{ __('4 - Muy buena') }}</option>
                <option value="3">{{ __('3 - Buena') }}</option>
                <option value="2">{{ __('2 - Regular') }}</option>
                <option value="1">{{ __('1 - Mala') }}</option>
            </select>
            <textarea name="comentario" rows="3" maxlength="500" placeholder="{{ __('Contá cómo fue (opcional)') }}" class="block w-full border rounded-xl p-3"></textarea>
            <button class="bg-[#102a35] text-white rounded-full px-6 py-3 font-bold">{{ __('Enviar reseña') }}</button>
        </form>
    @endif

    <div class="mt-8 space-y-4">
        @foreach($resenas as $resena)
            <article class="bg-white border border-[#e8e3da] rounded-2xl p-6">
                <p class="text-[#e6ae69]">{{ str_repeat('★', $resena->calificacion) }}{{ str_repeat('☆', 5 - $resena->calificacion) }}</p>
                @if($resena->comentario)
                    <p class="mt-2 text-slate-700">{{ $resena->comentario }}</p>
                @endif
                <p class="text-xs text-slate-500 mt-3">{{ explode(' ', $resena->usuario->name)[0] }} · {{ $resena->created_at->format('d/m/Y') }}</p>
            </article>
        @endforeach
    </div>
</section>

@php
    $textos = [
        'linkCopiado' => __('¡Link copiado!'),
        'noCopiado' => __('No se pudo copiar'),
        'consultando' => __('Consultando cupos...'),
        'sinLugar' => __('No quedan lugares para esa fecha.'),
        'uno' => __('Quedan :n lugar para esa fecha.'),
        'varios' => __('Quedan :n lugares para esa fecha.'),
        'error' => __('No pudimos consultar los cupos. Intentá de nuevo.'),
    ];
@endphp

<script>
    const t = @json($textos);

    document.getElementById('copiar-link').addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(@json(url()->current()));
            this.textContent = t.linkCopiado;
        } catch (e) {
            this.textContent = t.noCopiado;
        }
    });

    const barraReserva = document.getElementById('barra-reserva');
    const bloqueReserva = document.getElementById('reserva');
    if (barraReserva && bloqueReserva && 'IntersectionObserver' in window) {
        new IntersectionObserver(function (entradas) {
            entradas.forEach(function (entrada) {
                barraReserva.classList.toggle('translate-y-full', entrada.isIntersecting);
            });
        }, { threshold: 0.1 }).observe(bloqueReserva);
    }

    const fechaInput = document.getElementById('fecha');
    const personasInput = document.getElementById('personas');
    const cuposInfo = document.getElementById('cupos-info');
    const botonReservar = document.getElementById('boton-reservar');
    const urlCupos = @json(route('excursiones.cupos', $excursion));

    if (fechaInput) {
        fechaInput.addEventListener('change', async function () {
            if (!fechaInput.value) return;
            cuposInfo.textContent = t.consultando;
            try {
                const res = await fetch(urlCupos + '?fecha=' + encodeURIComponent(fechaInput.value), { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                const disponibles = data.disponibles;

                if (disponibles === 0) {
                    cuposInfo.textContent = t.sinLugar;
                    botonReservar.disabled = true;
                    return;
                }

                botonReservar.disabled = false;
                cuposInfo.textContent = (disponibles === 1 ? t.uno : t.varios).replace(':n', disponibles);
                personasInput.max = Math.min(10, disponibles);
                if (Number(personasInput.value) > disponibles) personasInput.value = disponibles;
            } catch (e) {
                cuposInfo.textContent = t.error;
            }
        });
    }
</script>
@endsection