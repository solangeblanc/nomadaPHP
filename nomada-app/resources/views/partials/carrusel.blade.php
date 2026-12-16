<div class="relative {{ $alto }} {{ $redondeo ?? '' }} overflow-hidden">
@if(count($imagenes) === 0)
    <div class="{{ $alto }} {{ $redondeo ?? '' }} fondo"></div>
@else
    <div class="{{ $alto }} {{ $redondeo ?? '' }} overflow-hidden" data-carrusel>
        <div class="flex h-full transition-transform duration-500" data-pista>
            @foreach($imagenes as $url)
                <img src="{{ $url }}" alt="{{ $alt }}" class="w-full h-full object-cover flex-shrink-0 transition-transform duration-700 group-hover:scale-105">
            @endforeach
        </div>

        @if(count($imagenes) > 1)
            <button type="button" data-anterior aria-label="Anterior" style="background-color:#ffffff !important;color:#14231c !important" class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full w-8 h-8 font-bold shadow">‹</button>
            <button type="button" data-siguiente aria-label="Siguiente" style="background-color:#ffffff !important;color:#14231c !important" class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full w-8 h-8 font-bold shadow">›</button>
            <div class="absolute bottom-3 inset-x-0 flex justify-center gap-1.5">
                @foreach($imagenes as $url)
                    <span data-punto class="w-2 h-2 rounded-full bg-white/50"></span>
                @endforeach
            </div>
        @endif
    </div>

    <script>
        (function () {
            document.querySelectorAll('[data-carrusel]:not([data-iniciado])').forEach(function (c) {
                c.setAttribute('data-iniciado', '1');
                const pista = c.querySelector('[data-pista]');
                const total = pista.children.length;
                const puntos = c.querySelectorAll('[data-punto]');
                let actual = 0;

                function ir(n) {
                    actual = (n + total) % total;
                    pista.style.transform = 'translateX(-' + (actual * 100) + '%)';
                    puntos.forEach(function (p, k) {
                        p.classList.toggle('bg-white', k === actual);
                        p.classList.toggle('bg-white/50', k !== actual);
                    });
                }

                const anterior = c.querySelector('[data-anterior]');
                const siguiente = c.querySelector('[data-siguiente]');
                if (anterior) anterior.addEventListener('click', function (e) { e.preventDefault(); ir(actual - 1); });
                if (siguiente) siguiente.addEventListener('click', function (e) { e.preventDefault(); ir(actual + 1); });

                ir(0);
            });
        })();
    </script>
@endif
</div>