<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Destino extends Model {
 protected $table='destinos';
 protected $fillable=['nombre','slug','provincia','descripcion','imagen_url','activo'];
 protected $casts=['activo'=>'boolean'];
 public function excursiones(): HasMany { return $this->hasMany(Excursion::class); }
}
