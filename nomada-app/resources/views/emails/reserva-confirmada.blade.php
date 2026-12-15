<!doctype html>
<html lang="{{ app()->getLocale() }}">
<body style="font-family:Arial,sans-serif;color:#1d2b2b;background:#f7f5f0;padding:24px">
<div style="max-width:560px;margin:auto;background:#ffffff;border-radius:16px;padding:32px">
<h2 style="color:#102a35;margin-top:0">{{ __('¡Tu reserva está confirmada!') }}</h2>
<p>{{ __('Hola :nombre, gracias por elegir Nómada.', ['nombre' => explode(' ', $reserva->usuario->name)[0]]) }}</p>
<p>
<b>{{ __('Experiencia:') }}</b> {{ $reserva->excursion->tituloLocal }}<br>
<b>{{ __('Destino:') }}</b> {{ $reserva->excursion->destino->nombre }}<br>
<b>{{ __('Fecha:') }}</b> {{ $reserva->fecha->format('d/m/Y') }}<br>
<b>{{ __('Personas:') }}</b> {{ $reserva->personas }}<br>
<b>{{ __('Código:') }}</b> {{ $reserva->codigo }}
</p>
<p>{{ __('Adjuntamos el comprobante en PDF.') }}</p>
<p style="color:#666;font-size:13px">{{ __('Proyecto demostrativo de portfolio.') }}</p>
</div>
</body>
</html>