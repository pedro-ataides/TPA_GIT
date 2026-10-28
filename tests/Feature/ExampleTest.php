<?php

it('returns a successful response', function () {
    $response = $this->get('/');
    $response->assertStatus(200);
});

// 🎫 Ticket #005: Teste de Proteção
it('bloqueia visitantes de enviarem perguntas', function () {
    $evento = \App\Models\Evento::factory()->create();
    
    $response = $this->post(route('eventos.perguntas.store', $evento->id), [
        'texto' => 'Uma pergunta de teste válida para o teste.'
    ]);

    // O middleware deve redirecionar para o login
    $response->assertRedirect(route('login.create'));
});