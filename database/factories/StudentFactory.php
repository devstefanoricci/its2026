<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\ClassRoom;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Student>
 */
class StudentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'class_room_id' => ClassRoom::factory(),
            'nome' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'matricola' => $this->faker->unique()->bothify('ST########'),
            'anno_corso' => $this->faker->numberBetween(1, 5),
        ];
    }
}
