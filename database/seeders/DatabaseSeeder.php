<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * php artisan db:seed → datos de prueba en local.
     * En producción crea el admin con: php artisan incuseg:admin
     */
    public function run(): void
    {
        $this->call(DemoSeeder::class);
    }
}
