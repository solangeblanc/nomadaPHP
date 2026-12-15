<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Mensaje extends Model {
 protected $table = 'mensajes';
 protected $fillable = ['nombre', 'email', 'asunto', 'mensaje', 'leido'];
 protected $casts = ['leido' => 'boolean'];
}