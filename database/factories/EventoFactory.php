<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Carbon;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Evento>
 */
class EventoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'titulo' => fake()->sentence(),
            'descricao' => fake()->paragraph(),
            'data_evento' => Carbon::now()->addDays(rand(1, 30)),
            // Cria um usuário dono do evento automaticamente
            'user_id' => User::factory(), 
        ];
    }
}