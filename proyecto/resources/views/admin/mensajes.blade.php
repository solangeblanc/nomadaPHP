@extends('layouts.nomada')
@section('titulo','Mensajes | Nómada')
@section('contenido')
<div class="max-w-7xl mx-auto px-5 py-12">
    <a href="{{ route('admin.inicio') }}" class="text-[#a7652f]">← Volver a administración</a>
    <h1 class="serif text-4xl mt-5 mb-8">Mensajes de contacto</h1>

    @if($mensajes->isEmpty())
        <p class="text-slate-600">Todavía no llegaron mensajes.</p>
    @else
        <div class="overflow-x-auto bg-white rounded-2xl border">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100">
                    <tr>
                        <th class="p-4">Fecha</th>
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Asunto</th>
                        <th class="p-4">Mensaje</th>
                        <th class="p-4">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mensajes as $m)
                        <tr class="border-t align-top {{ $m->leido ? '' : 'bg-amber-50' }}">
                            <td class="p-4 whitespace-nowrap">{{ $m->created_at->format('d/m/Y H:i') }}</td>
                            <td class="p-4">{{ $m->nombre }}</td>
                            <td class="p-4"><a href="mailto:{{ $m->email }}" class="text-[#a7652f] underline">{{ $m->email }}</a></td>
                            <td class="p-4 font-semibold">{{ $m->asunto }}</td>
                            <td class="p-4 max-w-md whitespace-pre-line">{{ $m->mensaje }}</td>
                            <td class="p-4">
                                @if($m->leido)
                                    <span class="text-slate-500">Leído</span>
                                @else
                                    <form method="POST" action="{{ route('admin.mensajes.leido', $m) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="text-[#a7652f] font-bold">Marcar como leído</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="mt-6">{{ $mensajes->links() }}</div>
    @endif
</div>
@endsection