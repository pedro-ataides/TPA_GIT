<?php

namespace Database\Factories;

use App\Models\Moderacao;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Moderacao>
 */
class ModeracaoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
    return [
        'pergunta_id' => \App\Models\Pergunta::factory(), // Cria uma pergunta vinculada
        'motivo' => fake()->sentence(10),
        'status' => 'analisando',
    ];
   }
}
