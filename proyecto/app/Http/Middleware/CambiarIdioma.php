<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
class CambiarIdioma {
 public function handle(Request $request, Closure $next) {
  $idioma = session('idioma', 'es');
  App::setLocale(in_array($idioma, ['es','en']) ? $idioma : 'es');
  return $next($request);
 }
}