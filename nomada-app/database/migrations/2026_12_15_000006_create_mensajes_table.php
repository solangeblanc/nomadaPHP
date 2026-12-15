<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::create('mensajes', function (Blueprint $t) {
   $t->id();
   $t->string('nombre', 100);
   $t->string('email', 150);
   $t->string('asunto', 150);
   $t->text('mensaje');
   $t->boolean('leido')->default(false);
   $t->timestamps();
  });
 }
 public function down(): void { Schema::dropIfExists('mensajes'); }
};