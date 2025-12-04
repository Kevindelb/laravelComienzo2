<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;

class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(6), // Frase de 6 palabras
            'contenido' => fake()->paragraphs(3, true), // 3 párrafos
            'usuario_id' => User::inRandomOrder()->first()->id, // Usuario aleatorio
        ];
    }
}