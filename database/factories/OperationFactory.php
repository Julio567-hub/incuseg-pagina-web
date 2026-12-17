<?php

namespace Database\Factories;

use App\Enums\OperationStatus;
use App\Models\Operation;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Operation>
 */
class OperationFactory extends Factory
{
    public function definition(): array
    {
        $ciudades = ['Guayaquil', 'Quito', 'Manta', 'Machala', 'Cuenca', 'Durán', 'Posorja', 'Santo Domingo'];

        return [
            'user_id' => User::factory(),
            'servicio' => fake()->randomElement(['custodia-armada', 'sellos-satelitales', 'seguridad-fisica']),
            'referencia' => strtoupper(fake()->bothify('????#######')),
            'origen' => fake()->randomElement($ciudades),
            'destino' => fake()->randomElement($ciudades),
            'programada_at' => fake()->dateTimeBetween('-20 days', '+10 days'),
            'estado' => fake()->randomElement(OperationStatus::cases()),
            'observaciones' => null,
        ];
    }
}
