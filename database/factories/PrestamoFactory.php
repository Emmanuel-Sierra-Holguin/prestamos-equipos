<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PrestamoFactory extends Factory
{
    public function definition(): array
    {
        $recursos = [
            'Portátil Lenovo + cargador',
            'Sala de Cómputo 1 - Puesto 08',
            'Proyector HDMI + cable VGA',
            'Sala de Cómputo 2 - Puesto 15',
            'Kit de red + ponchadora',
        ];

        return [
            'codigo_equipo' => 'EQ-' . $this->faker->unique()->numerify('####'),
            'equipo_o_sala' => $this->faker->randomElement($recursos),
            'solicitante' => $this->faker->name(),
            'ficha_o_area' => $this->faker->optional()->numerify('#######'),
        ];
    }
}