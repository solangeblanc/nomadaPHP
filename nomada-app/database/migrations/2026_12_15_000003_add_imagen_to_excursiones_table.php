<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('excursiones', function (Blueprint $t) {
   $t->string('imagen')->nullable()->after('activo');
  });
 }
 public function down(): void {
  Schema::table('excursiones', function (Blueprint $t) {
   $t->dropColumn('imagen');
  });
 }
};