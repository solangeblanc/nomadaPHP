<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('destinos', function (Blueprint $t) {
   $t->decimal('latitud', 10, 7)->nullable();
   $t->decimal('longitud', 10, 7)->nullable();
  });
  $coordenadas = [
   'Río Negro' => [-41.1335, -71.3103],
   'Salta' => [-24.7859, -65.4117],
   'Mendoza' => [-32.8895, -68.8458],
  ];
  foreach ($coordenadas as $provincia => [$lat, $lng]) {
   DB::table('destinos')->where('provincia', $provincia)->update(['latitud' => $lat, 'longitud' => $lng]);
  }
 }
 public function down(): void {
  Schema::table('destinos', function (Blueprint $t) {
   $t->dropColumn(['latitud', 'longitud']);
  });
 }
};