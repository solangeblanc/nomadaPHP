<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Destino;
use App\Models\Excursion;
class DatabaseSeeder extends Seeder {
 public function run(): void {
  User::firstOrCreate(['email'=>'admin@nomada.test'],['name'=>'Administración Nómada','password'=>'Password123!','es_administrador'=>true]);
  User::firstOrCreate(['email'=>'cliente@nomada.test'],['name'=>'Cliente de Demostración','password'=>'Password123!','es_administrador'=>false]);
  $bariloche=Destino::firstOrCreate(['slug'=>'bariloche'],['nombre'=>'Bariloche','provincia'=>'Río Negro','descripcion'=>'Lagos, montañas y experiencias inolvidables en la Patagonia.']);
  $salta=Destino::firstOrCreate(['slug'=>'salta'],['nombre'=>'Salta y alrededores','provincia'=>'Salta','descripcion'=>'Paisajes de altura, cultura y gastronomía del norte argentino.']);
  $mendoza=Destino::firstOrCreate(['slug'=>'mendoza'],['nombre'=>'Mendoza','provincia'=>'Mendoza','descripcion'=>'Viñedos, cordillera y experiencias enoturísticas.']);
  $items=[
   [$bariloche,'Circuito Chico','Recorrido panorámico por los paisajes más emblemáticos de Bariloche.',18500,18,4],
   [$bariloche,'Navegación por el Nahuel Huapi','Una experiencia para descubrir el lago y sus paisajes.',32000,12,5],
   [$salta,'Quebrada de San Lorenzo','Naturaleza y senderos entre yungas y montañas.',14000,16,3],
   [$salta,'Excursión a Cafayate','Ruta escénica por formaciones rocosas y valles coloridos.',42000,15,10],
   [$mendoza,'Experiencia de bodegas','Visita guiada y degustación en bodegas mendocinas.',35000,10,6],
   [$mendoza,'Alta montaña','Un recorrido por la cordillera y sus miradores.',48000,18,11]
  ];
  foreach($items as [$destino,$titulo,$desc,$precio,$capacidad,$horas]) Excursion::firstOrCreate(['slug'=>\Illuminate\Support\Str::slug($titulo).'-'.$destino->id],['destino_id'=>$destino->id,'titulo'=>$titulo,'resumen'=>$desc,'descripcion'=>$desc.' Incluye acompañamiento de guía local y tiempo para disfrutar del entorno.','precio'=>$precio,'capacidad'=>$capacidad,'duracion_horas'=>$horas,'activo'=>true]);
 }
}
