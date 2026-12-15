<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Destino;
use App\Models\Excursion;
class ReservaTest extends TestCase {
 use RefreshDatabase;
 public function test_usuario_puede_crear_reserva_con_cupo(): void {
  $u=User::factory()->create();
  $d=Destino::create(['nombre'=>'Destino test','slug'=>'destino-test','provincia'=>'Prueba','descripcion'=>'Descripción']);
  $e=Excursion::create(['destino_id'=>$d->id,'titulo'=>'Tour de prueba','slug'=>'tour-prueba','resumen'=>'Resumen','descripcion'=>'Detalle','precio'=>1000,'capacidad'=>5,'duracion_horas'=>2,'activo'=>true]);
  $this->actingAs($u)->post(route('reservas.crear',$e),['fecha'=>now()->addDays(2)->toDateString(),'personas'=>2])->assertRedirect(route('reservas.index'));
  $this->assertDatabaseHas('reservas',['usuario_id'=>$u->id,'excursion_id'=>$e->id,'personas'=>2]);
 }
}
