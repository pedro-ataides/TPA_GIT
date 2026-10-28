<?php

namespace Database\Factories;

use App\Models\Evento;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pergunta>
 */
class PerguntaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'evento_id' => Evento::factory(), // Cria um evento automaticamente se não for passado
            'user_id' => User::factory(),     // Cria um usuário automaticamente se não for passado
            'texto' => fake()->sentence(15),  // Gera uma frase com 15 palavras
            'status' => 'pendente',
            'is_public' => false,             // Por padrão, nasce oculta
        ];
    }
}