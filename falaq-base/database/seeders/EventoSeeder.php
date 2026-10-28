<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EventoSeeder extends Seeder
{
    public function run(): void
    {
        // Cria um usuário padrão para ser dono dos eventos
        $user = User::create([
            'name' => 'nato-re',
            'email' => 'nato-re@gmail.com',
            'password' => Hash::make('12341234'),
        ]);

        // Evento Principal
        Evento::create([
            'titulo'      => 'Palestra Principal: O Futuro da Computação em Nuvem',
            'descricao'   => 'Evento corporativo de tecnologia com 500 participantes simultâneos.',
            'data_evento' => Carbon::now(),
            'user_id'     => $user->id,
        ]);

        // Workshop
        Evento::create([
            'titulo'      => 'Workshop: Service Container na prática',
            'descricao'   => 'Minicurso prático sobre arquitetura MVC e Eloquent.',
            'data_evento' => Carbon::now()->addDays(1),
            'user_id'     => $user->id,
        ]);

        // 100 Eventos de Teste
        for ($i = 0; $i < 100; $i++) {
            Evento::create([
                'titulo'      => 'Teste: ' . $i,
                'descricao'   => 'Evento de teste para simular carga.',
                'data_evento' => Carbon::now()->addDays(2),
                'user_id'     => $user->id,
            ]);
        }
    }
}