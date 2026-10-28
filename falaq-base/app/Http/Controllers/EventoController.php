<?php

namespace App\Http\Controllers;

use App\Http\Requests\EventoFormRequest;
use App\Models\Evento;
use App\Models\Pergunta;
use App\Http\Requests\StorePerguntaRequest;

class EventoController extends Controller
{
    public function index()
    {
        $eventos = Evento::latest()->get();
        return view('eventos.index', compact('eventos'));
    }

    public function create()
    {
        return view('eventos.create');
    }

    public function store(EventoFormRequest $request)
    {
        $evento = $request->user()->eventos()->create($request->validated());
        return redirect()->route('eventos.show', $evento->id);
    }

    public function show($id)
    {
        $evento = Evento::findOrFail($id);
        
        // Verifica se o usuário logado é o organizador
        $isOwner = auth()->check() && auth()->id() === $evento->user_id;

        $query = Pergunta::with(['user', 'votos'])
            ->withCount('votos')
            ->where('evento_id', $evento->id);

        if ($isOwner) {
            // Organizador vê TUDO (pendentes primeiro, depois as aprovadas por votos)
            $query->orderBy('is_public', 'asc') 
                  ->orderByDesc('votos_count')
                  ->latest();
        } else {
            // Usuários normais e visitantes só veem as APROVADAS (is_public = true)
            $query->where('is_public', true)
                  ->orderByDesc('votos_count')
                  ->latest();
        }

        $perguntas = $query->paginate(10);

        return view('eventos.show', compact('evento', 'perguntas', 'isOwner'));
    }

    public function storePergunta(StorePerguntaRequest $request, $id)
    {
        $validated = $request->validated();

        Pergunta::create([
            'evento_id' => $validated['evento_id'],
            'user_id'   => $request->user()->id,
            'texto'     => $validated['texto'],
            'status'    => 'pendente',
            'is_public' => false,
        ]);

        return redirect()->route('eventos.show', $validated['evento_id'])
            ->with('sucesso', 'Sua pergunta foi enviada e está aguardando moderação!');
    }
}