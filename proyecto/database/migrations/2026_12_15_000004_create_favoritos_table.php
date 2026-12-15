<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('favoritos', function (Blueprint $t) {
   $t->id();
   $t->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
   $t->foreignId('excursion_id')->constrained('excursiones')->cascadeOnDelete();
   $t->timestamps();
   $t->unique(['usuario_id', 'excursion_id']);
  });
 }
 public function down(): void { Schema::dropIfExists('favoritos'); }
};