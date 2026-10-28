<?php

namespace App\Http\Controllers;

use App\Models\Pergunta;
use Illuminate\Http\Request;

class PerguntaController extends Controller
{
    // 🎫 Ticket #011: Alternância de voto (Toggle)
    public function votar(Pergunta $pergunta)
    {
        // O toggle() adiciona o voto se não existir, e remove se já existir
        $pergunta->votos()->toggle(auth()->id());

        // Retorna para a mesma página com uma mensagem de sucesso
        return back()->with('sucesso', 'Seu voto foi registrado/atualizado!');
    }

    // Aprovar ou Rejeitar uma pergunta pendente (Ação do Organizador)
    public function updateStatus(Request $request, Pergunta $pergunta)
    {
        // Garante que apenas o dono do evento pode aprovar/rejeitar a pergunta
        if (auth()->id() !== $pergunta->evento->user_id) {
            abort(403, 'Acesso negado. Apenas o organizador pode fazer isso.');
        }

        $request->validate([
            'status' => 'required|in:aprovado,rejeitado'
        ]);

        if ($request->status === 'aprovado') {
            $pergunta->update(['is_public' => true, 'status' => 'aprovado']);
            $msg = 'Pergunta aprovada e publicada com sucesso!';
        } else {
            $pergunta->update(['is_public' => false, 'status' => 'rejeitado']);
            $msg = 'Pergunta rejeitada e ocultada.';
        }

        return back()->with('sucesso', $msg);
    }
}