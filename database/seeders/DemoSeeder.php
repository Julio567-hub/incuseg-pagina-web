<?php

namespace Database\Seeders;

use App\Enums\OperationStatus;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba SOLO para local: php artisan db:seed --class=DemoSeeder
 * Admin:   admin@incuseg.test   / Admin12345
 * Cliente: cliente@incuseg.test / Cliente12345
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->isProduction()) {
            $this->command->error('DemoSeeder no se ejecuta en producción.');

            return;
        }

        User::factory()->admin()->create([
            'name' => 'Admin Demo', 'email' => 'admin@incuseg.test', 'password' => 'Admin12345',
        ]);

        $cliente = User::factory()->create([
            'name' => 'María Pérez', 'empresa' => 'Exportadora Demo S.A.', 'ruc' => '0990000000001',
            'email' => 'cliente@incuseg.test', 'password' => 'Cliente12345',
        ]);

        Operation::factory(12)->for($cliente, 'cliente')->create();
        Operation::factory()->for($cliente, 'cliente')->create([
            'estado' => OperationStatus::EnCurso, 'programada_at' => now(), 'origen' => 'Puerto de Guayaquil', 'destino' => 'Quito',
            'observaciones' => 'Salida 06:00. Custodia con 2 agentes y sello satelital.',
        ]);

        // Otro cliente con sus propias operaciones (para comprobar que no se mezclan)
        Operation::factory(5)->for(User::factory()->create(['empresa' => 'Importadora Ejemplo Cía. Ltda.']), 'cliente')->create();

        $this->command->info('Demo listo → admin@incuseg.test / Admin12345  ·  cliente@incuseg.test / Cliente12345');
    }
}
