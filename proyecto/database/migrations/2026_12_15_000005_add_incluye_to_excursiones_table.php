<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
  Schema::table('excursiones', function (Blueprint $t) {
   $t->json('incluye')->nullable()->after('imagen');
  });
  DB::table('excursiones')->update(['incluye' => json_encode(['guia'])]);
 }
 public function down(): void {
  Schema::table('excursiones', function (Blueprint $t) {
   $t->dropColumn('incluye');
  });
 }
};