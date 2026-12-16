<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  $fotos = [
   'Experiencia de bodegas' => ['bodega1.webp', 'bodega2.webp'],
   'Alta montaña' => ['montana1.jpg', 'montana2.jpg'],
  ];
  foreach ($fotos as $titulo => $archivos) {
   $id = DB::table('excursiones')->where('titulo', $titulo)->value('id');
   if (!$id) continue;
   foreach ($archivos as $orden => $archivo) {
    DB::table('imagenes_excursion')->insert([
     'excursion_id' => $id,
     'ruta' => 'fotos/excursiones/'.$archivo,
     'orden' => $orden,
     'created_at' => now(),
     'updated_at' => now(),
    ]);
   }
  }
 }
 public function down(): void {
  $ids = DB::table('excursiones')->whereIn('titulo', ['Experiencia de bodegas', 'Alta montaña'])->pluck('id');
  DB::table('imagenes_excursion')->whereIn('excursion_id', $ids)->delete();
 }
};