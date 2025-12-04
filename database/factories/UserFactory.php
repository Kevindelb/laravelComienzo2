<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

class UserFactory extends Factory
{
    /**
     * Define the model's default state.
     */
    public function definition(): array
    {
        $login = fake()->unique()->userName();
        
        return [
            'login' => $login,
            'password' => Hash::make($login), // Encripta el password (usamos el mismo login)
        ];
    }
}