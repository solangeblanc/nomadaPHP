@extends('layouts.nomada')
@section('titulo','Administración | Nómada')
@section('contenido')
<div class="max-w-7xl mx-auto px-5 py-12">

    <div class="flex flex-wrap justify-between items-center gap-4">
        <div>
            <p class="text-[#b77a42] uppercase tracking-widest text-xs font-bold">Centro de control</p>
            <h1 class="serif text-5xl mt-2">Administración</h1>
        </div>
        <a href="{{ route('admin.excursiones.crear') }}" class="bg-[#102a35] text-white px-6 py-3 rounded-full font-bold">+ Nueva excursión</a>
    </div>

    <div class="grid sm:grid-cols-2 lg:grid-cols-6 gap-4 my-9">
        <div class="bg-white p-5 rounded-2xl border">
            <p class="text-xs text-slate-500">Reservas confirmadas</p>
            <p class="text-2xl font-bold mt-2">{{ $cantConfirmadas }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border">
            <p class="text-xs text-slate-500">Canceladas</p>
            <p class="text-2xl font-bold mt-2">{{ $canceladas }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border">
            <p class="text-xs text-slate-500">Ingresos confirmados (ARS)</p>
            <p class="text-2xl font-bold mt-2">${{ number_format($ingresos,0,',','.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border">
            <p class="text-xs text-slate-500">Ticket promedio (ARS)</p>
            <p class="text-2xl font-bold mt-2">${{ number_format($ticketPromedio,0,',','.') }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border">
            <p class="text-xs text-slate-500">Calificación promedio</p>
            <p class="text-2xl font-bold mt-2">{{ $calificacion ? $calificacion.' / 5' : '—' }}</p>
        </div>
        <div class="bg-white p-5 rounded-2xl border">
            <p class="text-xs text-slate-500">Excursiones</p>
            <p class="text-2xl font-bold mt-2">{{ $totalExcursiones }}</p>
        </div>
    </div>

    <div class="grid lg:grid-cols-2 gap-6 mb-10">
        <div class="bg-white border rounded-2xl p-6">
            <h2 class="font-bold text-lg mb-6">Ingresos de los últimos 6 meses</h2>
            <div class="flex items-end gap-3 h-56">
                @foreach($valoresMes as $i => $valor)
                    <div class="flex-1 h-full flex flex-col justify-end items-center">
                        <span class="text-xs text-slate-500 mb-1">${{ number_format($valor,0,',','.') }}</span>
                        <div class="w-full bg-[#b77a42] rounded-t-lg" style="height: {{ round($valor / $maxMes * 100) }}%"></div>
                        <span class="text-xs mt-2">{{ $labelsMes[$i] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="bg-white border rounded-2xl p-6">
            <h2 class="font-bold text-lg mb-4">Excursiones con más ingresos</h2>
            @if($porExcursion->isEmpty())
                <p class="text-slate-500 text-sm">Todavía no hay reservas confirmadas.</p>
            @else
                <table class="w-full text-sm text-left">
                    <thead class="text-slate-500">
                        <tr>
                            <th class="py-2">Excursión</th>
                            <th class="py-2">Reservas</th>
                            <th class="py-2">Personas</th>
                            <th class="py-2">Ingresos</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($porExcursion as $fila)
                            <tr class="border-t">
                                <td class="py-3 font-semibold">{{ $fila->titulo }}</td>
                                <td class="py-3">{{ $fila->cantidad }}</td>
                                <td class="py-3">{{ $fila->personas }}</td>
                                <td class="py-3">${{ number_format($fila->ingresos,0,',','.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <div class="flex flex-wrap justify-between items-center gap-4 mb-4">
        <h2 class="text-2xl font-bold">Reservas recientes</h2>
        <a href="{{ route('admin.reservas.exportar') }}" class="border border-[#102a35] text-[#102a35] px-5 py-2 rounded-full font-semibold hover:bg-[#102a35] hover:text-white">Descargar CSV</a>
    </div>

    <div class="overflow-x-auto bg-white rounded-2xl border">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-100">
                <tr>
                    <th class="p-4">Código</th>
                    <th class="p-4">Cliente</th>
                    <th class="p-4">Excursión</th>
                    <th class="p-4">Fecha</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4">Acción</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservas as $r)
                    <tr class="border-t">
                        <td class="p-4 font-bold">{{ $r->codigo }}</td>
                        <td class="p-4">{{ $r->usuario->name }}</td>
                        <td class="p-4">{{ $r->excursion->titulo }}</td>
                        <td class="p-4">{{ $r->fecha->format('d/m/Y') }}</td>
                        <td class="p-4">{{ $r->estado }}</td>
                        <td class="p-4">
                            <form method="POST" action="{{ route('admin.reservas.estado', $r) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="estado" class="border rounded p-1">
                                    <option value="confirmada">Confirmada</option>
                                    <option value="pendiente">Pendiente</option>
                                    <option value="cancelada">Cancelada</option>
                                </select>
                                <button class="text-[#a7652f] font-bold">Guardar</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <div class="mt-6">{{ $reservas->links() }}</div>
</div>
@endsection