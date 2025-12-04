<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Obtener todos los usuarios
        $usuarios = User::all();
        
        // Crear 3 posts para cada usuario
        foreach ($usuarios as $usuario) {
            Post::factory()->count(3)->create([
                'usuario_id' => $usuario->id
            ]);
        }
    }
}