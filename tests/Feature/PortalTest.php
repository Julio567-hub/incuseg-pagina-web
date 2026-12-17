<?php

namespace Tests\Feature;

use App\Enums\OperationStatus;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PortalTest extends TestCase
{
    use RefreshDatabase;

    /* ---------- Login ---------- */

    public function test_invitado_es_enviado_al_login(): void
    {
        $this->get('/portal')->assertRedirect('/login');
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_cliente_inicia_sesion_y_llega_a_su_portal(): void
    {
        $client = User::factory()->create(['password' => 'Clave12345']);

        $this->post('/login', ['email' => $client->email, 'password' => 'Clave12345'])
            ->assertRedirect(route('portal.dashboard'));

        $this->assertAuthenticatedAs($client);
        $this->assertNotNull($client->fresh()->last_login_at);
        $this->get('/portal')->assertOk()->assertSee($client->empresa);
    }

    public function test_admin_inicia_sesion_y_llega_a_administracion(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'Clave12345']);

        $this->post('/login', ['email' => $admin->email, 'password' => 'Clave12345'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_contrasena_incorrecta_no_entra(): void
    {
        $client = User::factory()->create(['password' => 'Clave12345']);

        $this->post('/login', ['email' => $client->email, 'password' => 'otra'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_usuario_inactivo_no_entra(): void
    {
        $client = User::factory()->inactive()->create(['password' => 'Clave12345']);

        $this->post('/login', ['email' => $client->email, 'password' => 'Clave12345'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_usuario_desactivado_pierde_la_sesion(): void
    {
        $client = User::factory()->create();
        $this->actingAs($client)->get('/portal')->assertOk();

        $client->update(['activo' => false]);

        $this->actingAs($client->fresh())->get('/portal')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_bloqueo_tras_varios_intentos_fallidos(): void
    {
        $client = User::factory()->create(['password' => 'Clave12345']);

        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => $client->email, 'password' => 'mala']);
        }

        $this->post('/login', ['email' => $client->email, 'password' => 'Clave12345'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_cerrar_sesion(): void
    {
        $this->actingAs(User::factory()->create())->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    /* ---------- Aislamiento entre clientes ---------- */

    public function test_cliente_solo_ve_sus_operaciones(): void
    {
        $client = User::factory()->create();
        $other = User::factory()->create();
        $mine = Operation::factory()->for($client, 'cliente')->create(['referencia' => 'MIA-001']);
        $theirs = Operation::factory()->for($other, 'cliente')->create(['referencia' => 'AJENA-999']);

        $this->actingAs($client)->get('/portal/operaciones')
            ->assertOk()->assertSee('MIA-001')->assertDontSee('AJENA-999');

        $this->actingAs($client)->get(route('portal.operations.show', $mine))->assertOk();
        $this->actingAs($client)->get(route('portal.operations.show', $theirs))->assertForbidden();
    }

    public function test_cliente_no_entra_a_administracion(): void
    {
        $this->actingAs(User::factory()->create())->get('/admin')->assertForbidden();
        $this->actingAs(User::factory()->create())->get('/admin/clientes')->assertForbidden();
    }

    public function test_filtro_por_estado(): void
    {
        $client = User::factory()->create();
        Operation::factory()->for($client, 'cliente')->create(['referencia' => 'EN-CURSO-1', 'estado' => OperationStatus::EnCurso]);
        Operation::factory()->for($client, 'cliente')->create(['referencia' => 'HECHA-1', 'estado' => OperationStatus::Completada]);

        $this->actingAs($client)->get('/portal/operaciones?estado=en_curso')
            ->assertSee('EN-CURSO-1')->assertDontSee('HECHA-1');
    }

    /* ---------- Documentos ---------- */

    public function test_admin_sube_documento_y_solo_el_dueno_lo_descarga(): void
    {
        Storage::fake('local');

        $admin = User::factory()->admin()->create();
        $client = User::factory()->create();
        $other = User::factory()->create();
        $op = Operation::factory()->for($client, 'cliente')->create();

        $this->actingAs($admin)->post(route('admin.operations.upload', $op), [
            'archivo' => UploadedFile::fake()->create('reporte.pdf', 200, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $doc = $op->documents()->first();
        $this->assertNotNull($doc);
        Storage::disk('local')->assertExists($doc->path);

        $this->actingAs($client)->get(route('portal.documents.download', $doc))->assertOk()->assertDownload('reporte.pdf');
        $this->actingAs($other)->get(route('portal.documents.download', $doc))->assertForbidden();
    }

    public function test_no_se_aceptan_archivos_peligrosos(): void
    {
        Storage::fake('local');
        $admin = User::factory()->admin()->create();
        $op = Operation::factory()->create();

        $this->actingAs($admin)->post(route('admin.operations.upload', $op), [
            'archivo' => UploadedFile::fake()->create('virus.php', 10, 'application/x-php'),
        ])->assertSessionHasErrors('archivo');

        $this->assertSame(0, $op->documents()->count());
    }

    /* ---------- Administración ---------- */

    public function test_admin_crea_cliente_que_puede_iniciar_sesion(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.clients.store'), [
            'name' => 'Ana Torres', 'empresa' => 'Logística Demo S.A.', 'ruc' => '0991234567001',
            'email' => 'ana@demo.com', 'password' => 'Inicio2026', 'password_confirmation' => 'Inicio2026', 'activo' => '1',
        ])->assertSessionHasNoErrors();

        $client = User::where('email', 'ana@demo.com')->first();
        $this->assertNotNull($client);
        $this->assertFalse($client->isAdmin());

        auth()->logout();
        $this->post('/login', ['email' => 'ana@demo.com', 'password' => 'Inicio2026'])->assertRedirect(route('portal.dashboard'));
    }

    public function test_admin_registra_y_actualiza_operacion(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.operations.store'), [
            'user_id' => $client->id, 'servicio' => 'custodia-armada', 'referencia' => 'MSCU1234567',
            'origen' => 'Guayaquil', 'destino' => 'Quito', 'programada_at' => '2026-12-20T06:00', 'estado' => 'programada',
        ])->assertSessionHasNoErrors();

        $op = Operation::where('referencia', 'MSCU1234567')->firstOrFail();
        $this->assertEquals($client->id, $op->user_id);

        $this->actingAs($admin)->put(route('admin.operations.update', $op), [
            'user_id' => $client->id, 'servicio' => 'custodia-armada', 'referencia' => 'MSCU1234567', 'estado' => 'en_curso',
        ])->assertSessionHasNoErrors();

        $this->assertSame(OperationStatus::EnCurso, $op->fresh()->estado);
    }

    public function test_operacion_no_se_asigna_a_un_admin(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.operations.store'), [
            'user_id' => $admin->id, 'servicio' => 'custodia-armada', 'referencia' => 'X1', 'estado' => 'programada',
        ])->assertSessionHasErrors('user_id');
    }

    public function test_paginas_de_administracion_cargan(): void
    {
        $admin = User::factory()->admin()->create();
        $op = Operation::factory()->create();

        foreach (['/admin', '/admin/clientes', '/admin/clientes/create', '/admin/operaciones', '/admin/operaciones/create', '/admin/mensajes', '/portal/perfil'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
        $this->actingAs($admin)->get(route('admin.operations.edit', $op))->assertOk();
        $this->actingAs($admin)->get(route('admin.clients.edit', $op->cliente))->assertOk();
    }

    public function test_cliente_cambia_su_contrasena(): void
    {
        $client = User::factory()->create(['password' => 'Vieja12345']);

        $this->actingAs($client)->put(route('portal.profile.password'), [
            'current_password' => 'Vieja12345', 'password' => 'Nueva12345', 'password_confirmation' => 'Nueva12345',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('Nueva12345', $client->fresh()->password));
    }
}
