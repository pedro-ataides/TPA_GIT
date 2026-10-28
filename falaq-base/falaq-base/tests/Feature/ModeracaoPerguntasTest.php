<?php

use App\Models\Evento;
use App\Models\Pergunta;
use App\Models\User;

it('bloqueia acesso anônimo ao tentar criar pergunta', function () {
    // Critério de Aceite 1 e 2
    $evento = Evento::factory()->create();
    
    $response = $this->post(route('eventos.perguntas.store', $evento->id), [
        'texto' => 'Pergunta enviada por um hacker anônimo.'
    ]);

    // Espera um redirect 302 para o login
    $response->assertRedirect(route('login.create'));
});

it('exibe apenas perguntas com is_public true na tela do evento', function () {
    // Critério de Aceite 3 e 4
    $evento = Evento::factory()->create();
    $user = User::factory()->create();

    // Cria uma pergunta APROVADA (deve aparecer)
    Pergunta::factory()->create([
        'evento_id' => $evento->id,
        'user_id' => $user->id,
        'texto' => 'Essa pergunta deve aparecer na tela!',
        'is_public' => true
    ]);

    // Cria uma pergunta PENDENTE (não deve aparecer)
    Pergunta::factory()->create([
        'evento_id' => $evento->id,
        'user_id' => $user->id,
        'texto' => 'Essa pergunta está aguardando moderação e deve ficar oculta.',
        'is_public' => false
    ]);

    $response = $this->get(route('eventos.show', $evento->id));

    $response->assertStatus(200);
    
    // Verifica se apenas 1 pergunta foi enviada para a view
    $response->assertViewHas('perguntas', function ($perguntas) {
        return $perguntas->total() === 1; 
    });
    
    // Verifica se a pergunta pública está lá e a privada NÃO está
    $response->assertSee('Essa pergunta deve aparecer na tela!');
    $response->assertDontSee('Essa pergunta está aguardando moderação e deve ficar oculta.');
});