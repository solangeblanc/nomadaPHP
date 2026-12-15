<!doctype html>
<html lang="{{ app()->getLocale() }}">
<head>
<meta charset="utf-8">
<style>body{font-family:DejaVu Sans,sans-serif;color:#1d2b2b}h1{color:#102a35} .linea{border-bottom:1px solid #ddd;padding:12px 0}.muted{color:#666}</style>
</head>
<body>
<h1>NÓMADA. — {{ __('Comprobante de reserva') }}</h1>
<p class="muted">{{ __('Documento demostrativo · No constituye factura fiscal.') }}</p>
<div class="linea"><b>{{ __('Código:') }}</b> {{ $reserva->codigo }}</div>
<div class="linea"><b>{{ __('Cliente:') }}</b> {{ $reserva->usuario->name }} ({{ $reserva->usuario->email }})</div>
<div class="linea"><b>{{ __('Experiencia:') }}</b> {{ $reserva->excursion->tituloLocal }} — {{ $reserva->excursion->destino->nombre }}</div>
<div class="linea"><b>{{ __('Fecha:') }}</b> {{ $reserva->fecha->format('d/m/Y') }}</div>
<div class="linea"><b>{{ __('Personas:') }}</b> {{ $reserva->personas }}</div>
<div class="linea"><b>{{ __('Estado:') }}</b> {{ __($reserva->estado) }}</div>
<h2>{{ __('Total:') }} ${{ number_format($reserva->importe_total,2,',','.') }} ARS</h2>
<p class="muted">{{ __('Gracias por elegir Nómada.') }}</p>
</body>
</html>