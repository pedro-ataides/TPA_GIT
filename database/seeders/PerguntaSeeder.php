<?php

namespace Database\Seeders;

use App\Models\Evento;
use App\Models\Pergunta;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PerguntaSeeder extends Seeder
{
    public function run(): void
    {
        // Recupera os dados criados pelo EventoSeeder
        $user = User::first();
        $eventoPrincipal = Evento::where('titulo', 'like', 'Palestra Principal%')->first();
        $workshop = Evento::where('titulo', 'like', 'Workshop%')->first();

        if (!$eventoPrincipal || !$workshop || !$user) {
            $this->command->error('Rode o EventoSeeder primeiro!');
            return;
        }

        // Injeta 5.000 perguntas de teste no evento principal
        $perguntas = [];
        $agora = Carbon::now();

        for ($i = 1; $i <= 5000; $i++) {
            $perguntas[] = [
                'evento_id'  => $eventoPrincipal->id,
                'user_id'    => $user->id,
                'texto'      => "Pergunta de teste #{$i}: Como a arquitetura lida com alta demanda de acessos simultâneos?",
                'status'     => 'pendente',
                'created_at' => $agora->copy()->subSeconds(5000 - $i),
                'updated_at' => $agora->copy()->subSeconds(5000 - $i),
            ];

            if ($i % 500 === 0) {
                Pergunta::insert($perguntas);
                $perguntas = [];
            }
        }

        // Flush final (garante que o último lote não seja perdido se o número não for múltiplo de 500)
        if (!empty($perguntas)) {
            Pergunta::insert($perguntas);
        }

        // Injeta 5 perguntas no workshop
        for ($j = 1; $j <= 5; $j++) {
            Pergunta::create([
                'evento_id'  => $workshop->id,
                'user_id'    => $user->id,
                'texto'      => "Pergunta do workshop #{$j}: O que é o Service Container?",
                'status'     => 'aprovado',
            ]);
        }
    }
}