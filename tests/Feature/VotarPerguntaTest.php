<?php

use App\Models\Evento;
use App\Models\Pergunta;
use App\Models\User;

it('permite que um usuario vote e remova o voto de uma pergunta', function () {
    $user = User::factory()->create();
    $evento = Evento::factory()->create();
    $pergunta = Pergunta::factory()->create([
        'evento_id' => $evento->id,
        'is_public' => true
    ]);

    // 1. Testa o Voto (Toggle adiciona)
    $this->actingAs($user)
        ->post(route('perguntas.votar', $pergunta))
        ->assertRedirect();

    // Verifica se o voto foi salvo no banco
    $this->assertDatabaseHas('pergunta_user', [
        'pergunta_id' => $pergunta->id,
        'user_id' => $user->id,
    ]);

    // 2. Testa a remoção do Voto (Toggle remove)
    $this->actingAs($user)
        ->post(route('perguntas.votar', $pergunta))
        ->assertRedirect();

    // Verifica se o voto foi removido do banco
    $this->assertDatabaseMissing('pergunta_user', [
        'pergunta_id' => $pergunta->id,
        'user_id' => $user->id,
    ]);
});