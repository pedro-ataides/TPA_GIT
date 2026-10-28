<?php

use App\Models\User;

it('exibe a página de criação de evento', function () {
    $user = User::factory()->create();
    
    // Critério: View existe e possui formulário completo
    $this->actingAs($user)
        ->get(route('eventos.create'))
        ->assertStatus(200)
        ->assertSee('Título do Evento')
        ->assertSee('Descrição')
        ->assertSee('Salvar Evento');
});

it('valida formulário em branco e mantém o old()', function () {
    $user = User::factory()->create();
    
    // Tenta enviar em branco
    $response = $this->actingAs($user)->post(route('eventos.store'), [
        'titulo' => '',
        'descricao' => ''
    ]);

    // Critério: exibe mensagens de erro nos campos
    $response->assertSessionHasErrors(['titulo', 'descricao']);
    
    // Critério: old() mantém os dados (mesmo que vazios no caso de erro)
    $response->assertSessionHasInput('titulo', '');
});