<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('excursiones', function (Blueprint $t) {
   $t->string('titulo_en')->nullable()->after('titulo');
   $t->text('resumen_en')->nullable()->after('resumen');
   $t->text('descripcion_en')->nullable()->after('descripcion');
  });

  $traducciones = [
   'Circuito Chico' => ['Circuito Chico', 'Scenic tour through the most iconic landscapes of Bariloche.', 'Scenic tour through the most iconic landscapes of Bariloche. Includes a local guide and free time to enjoy the surroundings.'],
   'Navegación por el Nahuel Huapi' => ['Boat trip on Nahuel Huapi Lake', 'An experience to discover the lake and its landscapes.', 'An experience to discover the lake and its landscapes. Includes a local guide and free time to enjoy the surroundings.'],
   'Quebrada de San Lorenzo' => ['Quebrada de San Lorenzo', 'Nature and trails between yungas and mountains.', 'Nature and trails between yungas and mountains. Includes a local guide and free time to enjoy the surroundings.'],
   'Excursión a Cafayate' => ['Day trip to Cafayate', 'Scenic route through rock formations and colorful valleys.', 'Scenic route through rock formations and colorful valleys. Includes a local guide and free time to enjoy the surroundings.'],
   'Experiencia de bodegas' => ['Winery experience', 'Guided visit and tasting at Mendoza wineries.', 'Guided visit and tasting at Mendoza wineries. Includes a local guide and free time to enjoy the surroundings.'],
   'Alta montaña' => ['High mountain tour', 'A journey through the mountain range and its viewpoints.', 'A journey through the mountain range and its viewpoints. Includes a local guide and free time to enjoy the surroundings.'],
  ];

  foreach ($traducciones as $tituloEs => [$titulo, $resumen, $descripcion]) {
   DB::table('excursiones')->where('titulo', $tituloEs)->update([
    'titulo_en' => $titulo,
    'resumen_en' => $resumen,
    'descripcion_en' => $descripcion,
   ]);
  }
 }
 public function down(): void {
  Schema::table('excursiones', function (Blueprint $t) {
   $t->dropColumn(['titulo_en', 'resumen_en', 'descripcion_en']);
  });
 }
};