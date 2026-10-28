<?php

use App\Models\Evento;
use App\Models\Pergunta;
use App\Models\User;

// Critério: Usuários anônimos são impedidos de votar
it('bloqueia usuarios anonimos de votarem', function () {
    $pergunta = Pergunta::factory()->create();

    $response = $this->post(route('perguntas.votar', $pergunta));

    // Verifica se foi redirecionado para o login (302)
    $response->assertRedirect(route('login.create'));
});

// Critério: Insere o voto (toggle) e Remove o voto (toggle)
it('permite que um usuario autenticado vote e remova o voto', function () {
    $user = User::factory()->create();
    $pergunta = Pergunta::factory()->create();

    // 1. Insere o voto
    $this->actingAs($user)
        ->post(route('perguntas.votar', $pergunta))
        ->assertRedirect();

    $this->assertDatabaseHas('pergunta_user', [
        'pergunta_id' => $pergunta->id,
        'user_id' => $user->id,
    ]);

    // 2. Remove o voto (mesma requisição)
    $this->actingAs($user)
        ->post(route('perguntas.votar', $pergunta))
        ->assertRedirect();

    $this->assertDatabaseMissing('pergunta_user', [
        'pergunta_id' => $pergunta->id,
        'user_id' => $user->id,
    ]);
});

// Critério: Ordenação pelo número de votos decrescente
it('ordena as perguntas pelas mais votadas na tela do evento', function () {
    $evento = Evento::factory()->create();
    $user1 = User::factory()->create();
    $user2 = User::factory()->create();
    $user3 = User::factory()->create();

    // Cria 3 perguntas no mesmo evento
    $perguntaMenosVotada = Pergunta::factory()->create(['evento_id' => $evento->id, 'is_public' => true]);
    $perguntaMaisVotada = Pergunta::factory()->create(['evento_id' => $evento->id, 'is_public' => true]);
    $perguntaMediana = Pergunta::factory()->create(['evento_id' => $evento->id, 'is_public' => true]);

    // Dá 2 votos para a "Mais Votada"
    $perguntaMaisVotada->votos()->attach([$user1->id, $user2->id]);
    
    // Dá 1 voto para a "Mediana"
    $perguntaMediana->votos()->attach([$user3->id]);

    // Acessa a tela do evento
    $response = $this->get(route('eventos.show', $evento->id));

    // Verifica se as perguntas chegaram na View na ordem correta
    $response->assertViewHas('perguntas', function ($perguntas) use ($perguntaMaisVotada, $perguntaMediana, $perguntaMenosVotada) {
        // O array da coleção deve ser: 0 => Mais Votada, 1 => Mediana, 2 => Menos Votada
        return $perguntas[0]->id === $perguntaMaisVotada->id &&
               $perguntas[1]->id === $perguntaMediana->id &&
               $perguntas[2]->id === $perguntaMenosVotada->id;
    });
});