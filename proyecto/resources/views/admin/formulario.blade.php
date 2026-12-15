@extends('layouts.nomada')
@section('titulo', isset($excursion) ? 'Editar excursión' : 'Nueva excursión')
@section('contenido')
<div class="max-w-3xl mx-auto px-5 py-12">
    <a href="{{ route('admin.inicio') }}" class="text-[#a7652f]">← Volver a administración</a>
    <h1 class="serif text-4xl mt-5 mb-8">{{ isset($excursion) ? 'Editar excursión' : 'Crear excursión' }}</h1>

    @php
        $seleccionados = old('incluye', $excursion->incluye ?? []);
        $opciones = ['transporte' => 'Transporte', 'comida' => 'Comida', 'guia' => 'Guía local', 'seguro' => 'Seguro', 'entradas' => 'Entradas', 'equipo' => 'Equipo'];
    @endphp

    <form method="POST" enctype="multipart/form-data" action="{{ isset($excursion) ? route('admin.excursiones.actualizar', $excursion) : route('admin.excursiones.guardar') }}" class="bg-white rounded-2xl p-7 border space-y-5">
        @csrf
        @if(isset($excursion)) @method('PUT') @endif

        <label class="block text-sm font-bold">Destino
            <select name="destino_id" required class="block w-full border rounded-xl p-3 mt-2">
                @foreach($destinos as $d)
                    <option value="{{ $d->id }}" @selected(old('destino_id', $excursion->destino_id ?? '') == $d->id)>{{ $d->nombre }}</option>
                @endforeach
            </select>
        </label>

        <div class="border rounded-xl p-5 space-y-4">
            <p class="text-sm font-bold text-[#102a35]">Versión en español</p>

            <label class="block text-sm font-bold">Título
                <input name="titulo" value="{{ old('titulo', $excursion->titulo ?? '') }}" required class="block w-full border rounded-xl p-3 mt-2">
            </label>

            <label class="block text-sm font-bold">Resumen breve
                <input name="resumen" value="{{ old('resumen', $excursion->resumen ?? '') }}" required class="block w-full border rounded-xl p-3 mt-2">
            </label>

            <label class="block text-sm font-bold">Descripción
                <textarea name="descripcion" required rows="5" class="block w-full border rounded-xl p-3 mt-2">{{ old('descripcion', $excursion->descripcion ?? '') }}</textarea>
            </label>
        </div>

        <div class="border rounded-xl p-5 space-y-4">
            <p class="text-sm font-bold text-[#102a35]">Versión en inglés <span class="font-normal text-slate-500">(opcional: si la dejás vacía, se muestra en español)</span></p>

            <label class="block text-sm font-bold">Título en inglés
                <input name="titulo_en" value="{{ old('titulo_en', $excursion->titulo_en ?? '') }}" class="block w-full border rounded-xl p-3 mt-2">
            </label>

            <label class="block text-sm font-bold">Resumen en inglés
                <input name="resumen_en" value="{{ old('resumen_en', $excursion->resumen_en ?? '') }}" class="block w-full border rounded-xl p-3 mt-2">
            </label>

            <label class="block text-sm font-bold">Descripción en inglés
                <textarea name="descripcion_en" rows="5" class="block w-full border rounded-xl p-3 mt-2">{{ old('descripcion_en', $excursion->descripcion_en ?? '') }}</textarea>
            </label>
        </div>

        <div class="border rounded-xl p-5 space-y-3">
            <p class="text-sm font-bold text-[#102a35]">¿Qué incluye?</p>
            <div class="grid sm:grid-cols-2 gap-3">
                @foreach($opciones as $clave => $nombre)
                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="incluye[]" value="{{ $clave }}" @checked(in_array($clave, $seleccionados))>
                        {{ $nombre }}
                    </label>
                @endforeach
            </div>
        </div>

        <div class="border rounded-xl p-5 space-y-3">
            <p class="text-sm font-bold text-[#102a35]">Foto de la excursión</p>

            @if(isset($excursion) && $excursion->imagen)
                <img src="{{ $excursion->imagen_url }}" alt="{{ $excursion->titulo }}" class="h-40 rounded-xl object-cover">
            @endif

            <input type="file" name="imagen" accept="image/jpeg,image/png,image/webp" class="block w-full text-sm">
            <p class="text-xs text-slate-500">JPG, PNG o WEBP, máximo 4 MB. Si no subís una nueva, se mantiene la actual.</p>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <label class="block text-sm font-bold">Precio (ARS)
                <input type="number" step="0.01" min="1" name="precio" value="{{ old('precio', $excursion->precio ?? '') }}" required class="block w-full border rounded-xl p-3 mt-2">
            </label>
            <label class="block text-sm font-bold">Cupos
                <input type="number" step="1" min="1" name="capacidad" value="{{ old('capacidad', $excursion->capacidad ?? '') }}" required class="block w-full border rounded-xl p-3 mt-2">
            </label>
            <label class="block text-sm font-bold">Duración (horas)
                <input type="number" step="1" min="1" name="duracion_horas" value="{{ old('duracion_horas', $excursion->duracion_horas ?? '') }}" required class="block w-full border rounded-xl p-3 mt-2">
            </label>
        </div>

        <label class="flex items-center gap-2">
            <input type="checkbox" name="activo" value="1" @checked(old('activo', $excursion->activo ?? true))>
            Publicar excursión
        </label>

        <button class="bg-[#102a35] text-white rounded-full px-7 py-3 font-bold">Guardar</button>
    </form>

    @if(isset($excursion))
        <form method="POST" action="{{ route('admin.excursiones.eliminar', $excursion) }}" class="mt-4" onsubmit="return confirm('¿Eliminar o desactivar esta excursión?')">
            @csrf
            @method('DELETE')
            <button class="text-red-700">Eliminar / desactivar excursión</button>
        </form>
    @endif
</div>
@endsection