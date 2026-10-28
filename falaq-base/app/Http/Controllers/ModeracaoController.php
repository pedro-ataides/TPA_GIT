<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use App\Models\Moderacao;
use App\Models\Pergunta;
use App\Http\Requests\StoreModeracaoRequest;
use Illuminate\Http\Request;

class ModeracaoController extends Controller
{
    // 🎫 Ticket #016: Registrar a denúncia
    public function store(StoreModeracaoRequest $request, Pergunta $pergunta)
    {
        $pergunta->moderacoes()->create([
            'motivo' => $request->validated('motivo'),
            'status' => 'analisando'
        ]);

        return back()->with('sucesso', 'Denúncia enviada! O organizador irá analisar.');
    }

    // 🎫 Ticket #016: Listar a fila de moderação do evento
    public function index(Evento $evento)
    {
        // Garante que apenas o dono do evento acesse a tela
        $this->authorize('moderate', $evento);

        // Filtra as moderações apenas das perguntas que pertencem a este evento
        $moderacoes = Moderacao::whereHas('pergunta', function ($query) use ($evento) {
                $query->where('evento_id', $evento->id);
            })
            ->with('pergunta') // Eager Loading solicitado no ticket
            ->latest()
            ->paginate(15);

        return view('moderacoes.index', compact('evento', 'moderacoes'));
    }

    // 🎫 Ticket #016: Aprovar ou Rejeitar
    public function updateStatus(Request $request, Moderacao $moderacao)
    {
        $this->authorize('moderate', $moderacao->pergunta->evento);

        $request->validate([
            'status' => 'required|in:aprovado,rejeitado'
        ]);

        $moderacao->update(['status' => $request->status]);

        if ($request->status === 'aprovado') {
            // Se a denúncia for aceita, a pergunta é APAGADA do banco de dados.
            // O Eloquent apaga também as moderações vinculadas (devido ao cascadeOnDelete da migration)
            $moderacao->pergunta->delete();
            
            return back()->with('sucesso', 'Denúncia aceita! A pergunta foi apagada permanentemente.');
        } else {
            // Se a denúncia for rejeitada, a pergunta volta a ser pública e visível.
            $moderacao->pergunta->update(['is_public' => true, 'status' => 'aprovado']);
            
            return back()->with('sucesso', 'Denúncia rejeitada. A pergunta foi mantida no evento.');
        }
    }
}