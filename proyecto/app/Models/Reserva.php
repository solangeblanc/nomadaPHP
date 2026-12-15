<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Reserva extends Model {
 protected $table='reservas';
 protected $fillable=['usuario_id','excursion_id','fecha','personas','importe_total','estado','codigo'];
 protected $casts=['fecha'=>'date','importe_total'=>'decimal:2'];
 public function usuario(): BelongsTo { return $this->belongsTo(User::class,'usuario_id'); }
 public function excursion(): BelongsTo { return $this->belongsTo(Excursion::class); }
}
