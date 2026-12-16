<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>@yield('titulo', __('Nómada | Experiencias'))</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <script>
        if (localStorage.getItem('tema') === 'oscuro') document.documentElement.classList.add('dark');
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'DM Sans', sans-serif; }
        .serif { font-family: 'Playfair Display', serif; }

        /* Paleta: verde lima sobre carbón */
        .fondo { background: linear-gradient(120deg, #14231c 0%, #2d7a5c 55%, #7cc38f 100%); }
        .bg-\[\#102a35\] { background-color: #14231c !important; }
        .hover\:bg-\[\#102a35\]:hover { background-color: #14231c !important; }
        .text-\[\#102a35\] { color: #14231c !important; }
        .border-\[\#102a35\] { border-color: #2d7a5c !important; }
        .hover\:text-white:hover { color: #ffffff !important; }
        .bg-\[\#e6ae69\] { background-color: #b5f0c0 !important; color: #14231c !important; }
        .text-\[\#e6ae69\] { color: #5fb878 !important; }
        .hover\:text-\[\#e6ae69\]:hover { color: #b5f0c0 !important; }
        .text-\[\#b77a42\] { color: #2d7a5c !important; }
        .bg-\[\#b77a42\] { background-color: #5fb878 !important; }
        .text-\[\#a7652f\] { color: #2d7a5c !important; }
        .hover\:text-\[\#a7652f\]:hover { color: #2d7a5c !important; }
        .hover\:bg-\[\#a7652f\]:hover { background-color: #2d7a5c !important; }
        .border-\[\#a7652f\] { border-color: #2d7a5c !important; }
        .bg-\[\#f7f5f0\] { background-color: #f3f7f4 !important; }
        .text-\[\#1d2b2b\] { color: #14231c !important; }
        .border-\[\#e8e3da\] { border-color: #d5e6da !important; }
        .text-\[\#214b50\] { color: #2d7a5c !important; }

        details > summary::-webkit-details-marker { display: none; }

        /* Animación de entrada */
        @keyframes subir { from { opacity: 0; transform: translateY(16px); } to { opacity: 1; transform: none; } }
        .reveal { animation: subir .7s ease both; }
        @media (prefers-reduced-motion: reduce) { .reveal { animation: none; } }

        /* Modo oscuro */
        html:not(.dark) .icono-sol { display: none; }
        html.dark .icono-luna { display: none; }
        html.dark body { background-color: #0a120e !important; color: #e3efe7 !important; }
        html.dark .bg-\[\#f3f7f4\], html.dark .bg-\[\#f7f5f0\] { background-color: #0a120e !important; }
        html.dark .bg-white { background-color: #132219 !important; }
        html.dark .bg-slate-100 { background-color: #1a2c22 !important; }
        html.dark .bg-slate-200 { background-color: #24402f !important; }
        html.dark .bg-amber-50 { background-color: #33301c !important; }
        html.dark .text-\[\#14231c\], html.dark .text-\[\#1d2b2b\], html.dark .text-\[\#102a35\]:not(.bg-\[\#e6ae69\]) { color: #e3efe7 !important; }
        html.dark .bg-\[\#e6ae69\] { background-color: #b5f0c0 !important; color: #14231c !important; }
        html.dark .text-slate-700, html.dark .text-slate-600 { color: #b3c9ba !important; }
        html.dark .text-slate-500, html.dark .text-slate-400 { color: #88a291 !important; }
        html.dark .border-\[\#d5e6da\], html.dark .border-\[\#e8e3da\], html.dark .border-slate-300 { border-color: #24402f !important; }
        html.dark .border-\[\#2d7a5c\] { border-color: #5fb878 !important; }
        html.dark input, html.dark select, html.dark textarea { background-color: #1a2c22 !important; color: #e3efe7 !important; }
        html.dark .text-\[\#2d7a5c\] { color: #9be3b4 !important; }
        html.dark .bg-emerald-100 { background-color: #1d4a33 !important; color: #d1f5dd !important; }
        html.dark .bg-red-100 { background-color: #5a2323 !important; color: #fee2e2 !important; }
    </style>
</head>
<body class="bg-[#f7f5f0] text-[#1d2b2b] min-h-screen flex flex-col">
    <header class="bg-[#102a35] text-white">
        <div class="max-w-7xl mx-auto px-5 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('inicio') }}" class="text-2xl font-bold tracking-wide">NÓMADA<span class="text-[#e6ae69]">.</span></a>

            <nav class="flex items-center gap-6 text-sm">
                <a href="{{ route('inicio') }}" class="hover:text-[#e6ae69]">{{ __('Explorar') }}</a>

                <details class="menu-desplegable relative">
                    <summary class="list-none cursor-pointer flex items-center gap-1 hover:text-[#e6ae69] select-none">
                        {{ __('Idioma') }} <span class="text-xs">▾</span>
                    </summary>
                    <div class="absolute right-0 mt-3 w-40 bg-white text-[#1d2b2b] rounded-2xl shadow-xl py-2 z-50">
                        <a href="{{ route('idioma', 'es') }}" class="block px-4 py-2 hover:bg-slate-100 {{ app()->getLocale() === 'es' ? 'font-bold' : '' }}">Español {{ app()->getLocale() === 'es' ? '✓' : '' }}</a>
                        <a href="{{ route('idioma', 'en') }}" class="block px-4 py-2 hover:bg-slate-100 {{ app()->getLocale() === 'en' ? 'font-bold' : '' }}">English {{ app()->getLocale() === 'en' ? '✓' : '' }}</a>
                    </div>
                </details>

                <a href="{{ route('contacto') }}" class="hover:text-[#e6ae69]">{{ __('Contacto') }}</a>

                <details class="menu-desplegable relative">
                    <summary class="list-none cursor-pointer flex items-center gap-1 hover:text-[#e6ae69] select-none">
                        {{ __('Mi cuenta') }} <span class="text-xs">▾</span>
                    </summary>
                    <div class="absolute right-0 mt-3 w-64 bg-white text-[#1d2b2b] rounded-2xl shadow-xl p-5 z-50">
                        @guest
                            <a href="{{ route('login') }}" class="block text-center bg-[#102a35] text-white rounded-full py-2 font-semibold">{{ __('Ingresar') }}</a>
                            <p class="text-center text-sm text-slate-600 mt-4">
                                {{ __('¿No tenés cuenta?') }}
                                <a href="{{ route('register') }}" class="text-[#a7652f] font-bold">{{ __('Crear cuenta') }}</a>
                            </p>
                        @else
                            <p class="text-sm font-bold">{{ auth()->user()->name }}</p>
                            <div class="h-px bg-slate-200 my-3"></div>
                            <div class="flex flex-col gap-2 text-sm">
                                <a href="{{ route('reservas.index') }}" class="hover:text-[#a7652f]">{{ __('Mis reservas') }}</a>
                                <a href="{{ route('favoritos.index') }}" class="hover:text-[#a7652f]">{{ __('Favoritos') }}</a>
                                @if(auth()->user()->esAdministrador())
                                    <a href="{{ route('admin.inicio') }}" class="text-[#a7652f] font-semibold">{{ __('Administración') }}</a>
                                    <a href="{{ route('admin.mensajes') }}" class="hover:text-[#a7652f]">{{ __('Mensajes') }}</a>
                                @endif
                            </div>
                            <div class="h-px bg-slate-200 my-3"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="text-sm text-red-700 hover:underline">{{ __('Salir') }}</button>
                            </form>
                        @endguest
                    </div>
                </details>

                <button type="button" id="tema" class="text-lg leading-none hover:opacity-70" aria-label="{{ __('Modo oscuro') }}">
                    <span class="icono-luna">🌙</span>
                    <span class="icono-sol">☀️</span>
                </button>
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @if(session('exito'))
            <div class="max-w-7xl mx-auto px-5 pt-5">
                <div class="bg-emerald-100 text-emerald-900 p-3 rounded-xl">{{ session('exito') }}</div>
            </div>
        @endif

        @if($errors->any())
            <div class="max-w-7xl mx-auto px-5 pt-5">
                <div class="bg-red-100 text-red-900 p-3 rounded-xl">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        @yield('contenido')
    </main>

    <footer class="mt-24 bg-[#14231c] text-white">
        <div class="max-w-7xl mx-auto px-5 py-14 grid gap-10 md:grid-cols-4">
            <div class="md:col-span-2">
                <strong class="text-2xl">NÓMADA<span class="text-[#b5f0c0]">.</span></strong>
                <p class="text-sm text-slate-300 mt-3 max-w-sm">{{ __('Experiencias para descubrir Argentina.') }}</p>
            </div>
            <div>
                <p class="text-xs uppercase tracking-widest text-[#b5f0c0] font-bold">{{ __('Navegación') }}</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('inicio') }}" class="hover:text-[#b5f0c0]">{{ __('Explorar') }}</a></li>
                    <li><a href="{{ route('contacto') }}" class="hover:text-[#b5f0c0]">{{ __('Contacto') }}</a></li>
                </ul>
            </div>
            <div>
                <p class="text-xs uppercase tracking-widest text-[#b5f0c0] font-bold">{{ __('Cuenta') }}</p>
                <ul class="mt-4 space-y-2 text-sm">
                    <li><a href="{{ route('login') }}" class="hover:text-[#b5f0c0]">{{ __('Ingresar') }}</a></li>
                    <li><a href="{{ route('reservas.index') }}" class="hover:text-[#b5f0c0]">{{ __('Mis reservas') }}</a></li>
                    <li><a href="{{ route('favoritos.index') }}" class="hover:text-[#b5f0c0]">{{ __('Favoritos') }}</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-white/10">
            <div class="max-w-7xl mx-auto px-5 py-5 text-xs text-slate-400 flex flex-wrap justify-between gap-2">
                <span>{{ __('Proyecto demostrativo de portfolio · PHP + Laravel') }}</span>
                <span>© {{ date('Y') }} Nómada</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const html = document.documentElement;
            const boton = document.getElementById('tema');
            const textos = @json(['modoClaro' => __('Modo claro'), 'modoOscuro' => __('Modo oscuro')]);

            function actualizarBoton() {
                const texto = html.classList.contains('dark') ? textos.modoClaro : textos.modoOscuro;
                boton.title = texto;
                boton.setAttribute('aria-label', texto);
            }

            actualizarBoton();
            boton.addEventListener('click', function () {
                html.classList.toggle('dark');
                localStorage.setItem('tema', html.classList.contains('dark') ? 'oscuro' : 'claro');
                actualizarBoton();
            });

            document.addEventListener('click', function (e) {
                document.querySelectorAll('details.menu-desplegable[open]').forEach(function (d) {
                    if (!d.contains(e.target)) d.removeAttribute('open');
                });
            });
        })();
    </script>
</body>
</html>