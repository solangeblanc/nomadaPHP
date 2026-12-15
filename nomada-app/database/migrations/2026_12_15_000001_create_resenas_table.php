<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('resenas', function (Blueprint $t) {
   $t->id();
   $t->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
   $t->foreignId('excursion_id')->constrained('excursiones')->cascadeOnDelete();
   $t->foreignId('reserva_id')->unique()->constrained('reservas')->cascadeOnDelete();
   $t->unsignedTinyInteger('calificacion');
   $t->text('comentario')->nullable();
   $t->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('resenas'); }
};