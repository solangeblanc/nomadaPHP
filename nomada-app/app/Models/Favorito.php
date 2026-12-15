<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Favorito extends Model {
 protected $table = 'favoritos';
 protected $fillable = ['usuario_id', 'excursion_id'];
 public function excursion(): BelongsTo { return $this->belongsTo(Excursion::class); }
}