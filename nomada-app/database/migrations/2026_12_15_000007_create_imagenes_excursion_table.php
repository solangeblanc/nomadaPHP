<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('imagenes_excursion', function (Blueprint $t) {
   $t->id();
   $t->foreignId('excursion_id')->constrained('excursiones')->cascadeOnDelete();
   $t->string('ruta');
   $t->unsignedSmallInteger('orden')->default(0);
   $t->timestamps();
  });

  $fotos = [
   'Navegación por el Nahuel Huapi' => ['NH1.jpg', 'NH3.jpg'],
   'Circuito Chico' => ['circuitoChico1.jpg', 'circuitochico2.webp'],
   'Quebrada de San Lorenzo' => ['quebrada1.jpg', 'quebrada2.jpg'],
   'Excursión a Cafayate' => ['cafayate1.webp', 'cafayate02.jpg'],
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
 public function down(): void { Schema::dropIfExists('imagenes_excursion'); }
};