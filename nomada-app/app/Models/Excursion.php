<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Excursion extends Model {
 protected $table='excursiones';
 protected $fillable=['destino_id','titulo','titulo_en','slug','resumen','resumen_en','descripcion','descripcion_en','precio','capacidad','duracion_horas','activo','imagen','incluye'];
 protected $casts=['precio'=>'decimal:2','activo'=>'boolean','incluye'=>'array'];
 public function destino(): BelongsTo { return $this->belongsTo(Destino::class); }
 public function reservas(): HasMany { return $this->hasMany(Reserva::class); }
 public function resenas(): HasMany { return $this->hasMany(Resena::class); }
 public function imagenes(): HasMany { return $this->hasMany(ImagenExcursion::class)->orderBy('orden'); }
 public function cuposDisponibles(string $fecha): int {
  $ocupados=(int)$this->reservas()->whereDate('fecha',$fecha)->where('estado','confirmada')->sum('personas');
  return max(0,$this->capacidad-$ocupados);
 }
 public function getTituloLocalAttribute(): string { return $this->textoLocal('titulo'); }
 public function getResumenLocalAttribute(): string { return $this->textoLocal('resumen'); }
 public function getDescripcionLocalAttribute(): string { return $this->textoLocal('descripcion'); }
 public function getImagenUrlAttribute(): ?string { return $this->imagen ? asset('storage/'.$this->imagen) : null; }
 public function getGaleriaAttribute(): array {
  $urls = $this->imagenes->map(fn ($i) => asset($i->ruta))->all();
  if (!$urls && $this->imagen_url) $urls = [$this->imagen_url];
  return $urls;
 }
 private function textoLocal(string $campo): string {
  $en = $this->{$campo.'_en'};
  return app()->getLocale() === 'en' && $en ? $en : $this->{$campo};
 }
}