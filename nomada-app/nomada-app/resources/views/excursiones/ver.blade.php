@extends('layouts.nomada')
@section('titulo', $excursion->titulo.' | Nómada')
@section('contenido')
<div class="max-w-6xl mx-auto px-5 py-12">
    <a href="{{ route('inicio') }}" class="text-[#a7652f] font-semibold">← Volver a experiencias</a>

    <div class="grid lg:grid-cols-5 gap-10 mt-6">
        <div class="lg:col-span-3">
            <div class="fondo rounded-3xl h-72 md:h-96"></div>

            <p class="uppercase tracking-widest text-[#b77a42] text-xs font-bold mt-8">{{ $excursion->destino->nombre }} · {{ $excursion->destino->provincia }}</p>
            <h1 class="serif text-5xl mt-3">{{ $excursion->titulo }}</h1>
            <p class="text-slate-600 text-lg mt-6">{{ $excursion->descripcion }}</p>

            <div class="flex gap-8 mt-8 text-sm">
                <span>◷ {{ $excursion->duracion_horas }} horas</span>
                <span>♧ Hasta {{ $excursion->capacidad }} personas</span>
            </div>

            @php
                $lugar = urlencode($excursion->destino->nombre.', '.$excursion->destino->provincia.', Argentina');
                $textoCompartir = $excursion->titulo.' - '.url()->current();
            @endphp

            <div class="flex flex-wrap gap-3 mt-8">
                <a href="https://www.google.com/maps/search/?api=1&query={{ $lugar }}" target="_blank" rel="noopener"
                   class="border border-[#102a35] text-[#102a35] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#102a35] hover:text-white">
                    Ver en mapa
                </a>
                <a href="https://wa.me/?text={{ urlencode($textoCompartir) }}" target="_blank" rel="noopener"
                   class="border border-[#102a35] text-[#102a35] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#102a35] hover:text-white">
                    Compartir por WhatsApp
                </a>
                <button type="button" id="copiar-link"
                        class="border border-[#102a35] text-[#102a35] rounded-full px-5 py-2 text-sm font-semibold hover:bg-[#102a35] hover:text-white">
                    Copiar link
                </button>
            </div>
        </div>

        <aside class="lg:col-span-2">
            <div class="bg-white border border-[#e8e3da] rounded-3xl p-7 shadow-sm sticky top-6">
                <p class="text-sm text-slate-500">Precio por persona</p>
                <p class="text-4xl font-bold mt-1">${{ number_format($excursion->precio,0,',','.') }}</p>
                <div class="h-px bg-slate-200 my-6"></div>

                @auth
                    <form method="POST" action="{{ route('reservas.crear',$excursion) }}" class="space-y-4">
                        @csrf
                        <label class="block text-sm font-semibold">Fecha de la excursión
                            <input type="date" id="fecha" name="fecha" min="{{ now()->toDateString() }}" required class="block w-full mt-2 border rounded-xl p-3">
                        </label>
                        <p id="cupos-info" class="text-sm font-semibold text-[#214b50] min-h-5"></p>
                        <label class="block text-sm font-semibold">Cantidad de personas
                            <input type="number" id="personas" name="personas" min="1" max="10" value="1" required class="block w-full mt-2 border rounded-xl p-3">
                        </label>
                        <button id="boton-reservar" class="w-full bg-[#102a35] text-white rounded-full py-3 font-bold disabled:opacity-40 disabled:cursor-not-allowed">Confirmar reserva</button>
                    </form>
                @else
                    <p class="text-sm text-slate-600">Ingresá o creá una cuenta para reservar esta experiencia.</p>
                    <a href="{{ route('login') }}" class="block text-center mt-5 bg-[#102a35] text-white rounded-full py-3 font-bold">Ingresar para reservar</a>
                @endauth

                <p class="text-xs text-slate-500 mt-5">La reserva queda confirmada al completar el formulario. No se realizan cobros en línea en esta demo.</p>
            </div>
        </aside>
    </div>
</div>

<script>
    document.getElementById('copiar-link').addEventListener('click', async function () {
        try {
            await navigator.clipboard.writeText(@json(url()->current()));
            this.textContent = '¡Link copiado!';
        } catch (e) {
            this.textContent = 'No se pudo copiar';
        }
    });

    const fechaInput = document.getElementById('fecha');
    const personasInput = document.getElementById('personas');
    const cuposInfo = document.getElementById('cupos-info');
    const botonReservar = document.getElementById('boton-reservar');
    const urlCupos = @json(route('excursiones.cupos', $excursion));

    if (fechaInput) {
        fechaInput.addEventListener('change', async function () {
            if (!fechaInput.value) return;
            cuposInfo.textContent = 'Consultando cupos...';
            try {
                const res = await fetch(urlCupos + '?fecha=' + encodeURIComponent(fechaInput.value), { headers: { 'Accept': 'application/json' } });
                const data = await res.json();
                const disponibles = data.disponibles;

                if (disponibles === 0) {
                    cuposInfo.textContent = 'No quedan lugares para esa fecha.';
                    botonReservar.disabled = true;
                    return;
                }

                botonReservar.disabled = false;
                cuposInfo.textContent = 'Quedan ' + disponibles + (disponibles === 1 ? ' lugar' : ' lugares') + ' para esa fecha.';
                personasInput.max = Math.min(10, disponibles);
                if (Number(personasInput.value) > disponibles) personasInput.value = disponibles;
            } catch (e) {
                cuposInfo.textContent = 'No pudimos consultar los cupos. Intentá de nuevo.';
            }
        });
    }
</script>
@endsection