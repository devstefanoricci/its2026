<?php

namespace Database\Factories;

use App\Models\ClassRoom;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<ClassRoom>
 */
class ClassRoomFactory extends Factory
{
    public function definition(): array
    {
        $nome = $this->faker->unique()->words(2, true);

        return [
            'nome' => ucfirst($nome),
            'slug' => Str::slug($nome),
            'data_inizio' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'data_fine' => $this->faker->dateTimeBetween('+5 months', '+9 months'),
        ];
    }
}
