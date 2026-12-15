<?php
namespace Tests\Feature;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
class InicioTest extends TestCase {
 use RefreshDatabase;
 public function test_portada_is_available(): void { $this->get('/')->assertOk()->assertSee('Experiencias destacadas'); }
}
