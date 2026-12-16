<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class ImagenExcursion extends Model {
 protected $table='imagenes_excursion';
 protected $fillable=['excursion_id','ruta','orden'];
 public function excursion(): BelongsTo { return $this->belongsTo(Excursion::class); }
}