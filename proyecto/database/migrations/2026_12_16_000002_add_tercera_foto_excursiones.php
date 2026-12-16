<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
return new class extends Migration {
 public function up(): void {
  $fotos = [
   'Circuito Chico' => 'circuitochico3.jpg',
   'Navegación por el Nahuel Huapi' => 'nahuelhuapi.jpg',
   'Quebrada de San Lorenzo' => 'quebrada3.jpg',
   'Excursión a Cafayate' => 'cafayate3.jpg',
   'Experiencia de bodegas' => 'mendoza3.jpg',
   'Alta montaña' => 'montana3.webp',
  ];
  foreach ($fotos as $titulo => $archivo) {
   $id = DB::table('excursiones')->where('titulo', $titulo)->value('id');
   if (!$id) continue;
   $orden = DB::table('imagenes_excursion')->where('excursion_id', $id)->count();
   DB::table('imagenes_excursion')->insert([
    'excursion_id' => $id,
    'ruta' => 'fotos/excursiones/'.$archivo,
    'orden' => $orden,
    'created_at' => now(),
    'updated_at' => now(),
   ]);
  }
 }
 public function down(): void {
  DB::table('imagenes_excursion')->whereIn('ruta', [
   'fotos/excursiones/circuitochico3.jpg',
   'fotos/excursiones/nahuelhuapi.jpg',
   'fotos/excursiones/quebrada3.jpg',
   'fotos/excursiones/cafayate3.jpg',
   'fotos/excursiones/mendoza3.jpg',
   'fotos/excursiones/montana3.webp',
  ])->delete();
 }
};