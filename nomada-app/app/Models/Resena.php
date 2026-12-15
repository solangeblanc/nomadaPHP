<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Resena extends Model {
 protected $table='resenas';
 protected $fillable=['usuario_id','excursion_id','reserva_id','calificacion','comentario'];
 public function usuario(): BelongsTo { return $this->belongsTo(User::class,'usuario_id'); }
 public function excursion(): BelongsTo { return $this->belongsTo(Excursion::class); }
 public function reserva(): BelongsTo { return $this->belongsTo(Reserva::class); }
}