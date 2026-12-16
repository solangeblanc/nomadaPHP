@php $principal = $imagenes[0] ?? null; @endphp
<div class="space-y-3">
    <div class="rounded-3xl h-72 md:h-96 overflow-hidden {{ $principal ? '' : 'fondo' }}">
        @if($principal)
            <img id="foto-principal" src="{{ $principal }}" alt="{{ $alt }}" class="w-full h-full object-cover transition-opacity duration-300">
        @endif
    </div>

    @if(count($imagenes) > 1)
        <div class="grid grid-cols-4 md:grid-cols-5 gap-3">
            @foreach($imagenes as $i => $url)
                <button type="button" data-miniatura="{{ $url }}" class="rounded-xl overflow-hidden h-20 ring-2 {{ $i === 0 ? 'ring-[#b5f0c0]' : 'ring-transparent' }} hover:opacity-80 transition">
                    <img src="{{ $url }}" alt="" class="w-full h-full object-cover">
                </button>
            @endforeach
        </div>

        <script>
            (function () {
                const principal = document.getElementById('foto-principal');
                if (!principal) return;
                const miniaturas = document.querySelectorAll('[data-miniatura]');
                miniaturas.forEach(function (b) {
                    b.addEventListener('click', function () {
                        principal.style.opacity = 0;
                        setTimeout(function () {
                            principal.src = b.getAttribute('data-miniatura');
                            principal.style.opacity = 1;
                        }, 150);
                        miniaturas.forEach(function (o) {
                            o.classList.toggle('ring-[#b5f0c0]', o === b);
                            o.classList.toggle('ring-transparent', o !== b);
                        });
                    });
                });
            })();
        </script>
    @endif
</div>