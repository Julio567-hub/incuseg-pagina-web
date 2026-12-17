<?php

namespace Tests\Feature;

use App\Mail\ContactReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_paginas_publicas_responden(): void
    {
        foreach (['/', '/nosotros', '/tecnologia', '/contacto', '/login'] as $url) {
            $this->get($url)->assertOk();
        }

        $this->get('/portal-clientes')->assertRedirect('/login');
    }

    public function test_cada_servicio_tiene_su_pagina(): void
    {
        foreach (array_keys(config('incuseg.services')) as $slug) {
            $this->get("/soluciones/{$slug}")->assertOk()->assertSee(config("incuseg.services.{$slug}.title"));
        }
    }

    public function test_servicio_inexistente_da_404(): void
    {
        $this->get('/soluciones/no-existe')->assertNotFound();
    }

    public function test_formulario_guarda_y_envia_correo(): void
    {
        Mail::fake();

        $this->post('/contacto', [
            'nombre' => 'Prueba',
            'email' => 'prueba@example.com',
            'servicio' => 'custodia-armada',
            'mensaje' => 'Necesito custodia para tres contenedores.',
        ])->assertRedirect('/contacto')->assertSessionHas('sent');

        $this->assertDatabaseHas('contact_messages', ['email' => 'prueba@example.com', 'servicio' => 'custodia-armada']);
        Mail::assertSent(ContactReceived::class);
    }

    public function test_formulario_valida_campos(): void
    {
        $this->post('/contacto', ['nombre' => '', 'email' => 'malo', 'mensaje' => 'corto', 'servicio' => 'inventado'])
            ->assertSessionHasErrors(['nombre', 'email', 'mensaje', 'servicio']);

        $this->assertSame(0, ContactMessage::count());
    }

    public function test_honeypot_no_guarda_bots(): void
    {
        $this->post('/contacto', [
            'nombre' => 'Bot', 'email' => 'bot@example.com', 'mensaje' => 'Mensaje de spam automático', 'website' => 'http://spam',
        ])->assertRedirect('/contacto');

        $this->assertSame(0, ContactMessage::count());
    }
}
