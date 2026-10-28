@extends('layouts.app')

@section('title', $evento->titulo . ' — FalaQ')

@section('content')
<div class="row">
    <!-- Formulário de envio de Pergunta -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm p-3">
            <h4 class="fw-bold mb-3">💬 Faça sua Pergunta</h4>
            <form action="{{ route('eventos.perguntas.store', $evento->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="texto" class="form-label text-secondary">Texto da Pergunta</label>

                    <!-- 🎫 Ticket #008: Adicionado o old('texto') para não perder o que foi digitado -->
                    <textarea name="texto" id="texto" rows="4" 
                              class="form-control bg-dark text-white border-secondary @error('texto') is-invalid border-red-500 @enderror"
                              placeholder="Digite sua dúvida ou comentário para o palestrante...">{{ old('texto') }}</textarea>

                    <!-- 🎫 Ticket #008: Exibindo o erro em vermelho -->
                    @error('texto')
                        <div class="invalid-feedback fw-bold text-red-500">
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100 fw-bold">Enviar Pergunta</button>
            </form>
        </div>
    </div>

    <!-- Lista de Perguntas -->
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold m-0">📋 Perguntas do Evento</h4>
            <span class="text-secondary small">Total no Banco: {{ $evento->perguntas->count() }}</span>
        </div>

        <!-- 🎫 Ticket #016: Link da Fila de Moderação (Só aparece se for o dono) -->
        @if(auth()->check() && auth()->id() === $evento->user_id)
            <div class="alert alert-warning d-flex justify-content-between align-items-center mb-3">
                <span>Você é o organizador deste evento.</span>
                <a href="{{ route('eventos.moderacoes', $evento) }}" class="btn btn-warning btn-sm fw-bold">Fila de Moderação</a>
            </div>
        @endif

        @forelse($perguntas as $pergunta)
            <!-- Alteração 1: Borda dinâmica (Vermelha para pendente, Azul para aprovada) -->
            <div class="card mb-3 shadow-sm border-start border-4 {{ $pergunta->is_public ? 'border-primary' : 'border-danger' }}">
                <div class="card-body">
                    <p class="fs-5 mb-2 text-white">{{ $pergunta->texto }}</p>
                    
                    <!-- Rodapé do Card -->
                    <div class="d-flex justify-content-between align-items-center text-secondary small mt-3 border-top pt-2">
                        
                        <!-- Informações (Autor + Data) -->
                        <div>
                            <!-- 🎫 Ticket #003: Nome do autor com fallback -->
                            <span>Por: <strong>{{ $pergunta->user->name ?? 'Anônimo' }}</strong></span>
                            <span class="ms-3">{{ $pergunta->created_at->format('d/m/Y H:i') }}</span>
                            <span class="ms-3 badge bg-secondary">{{ $pergunta->status }}</span>
                        </div>

                        <!-- Ações -->
                        @if($pergunta->is_public)
                            <!-- Se a pergunta for PÚBLICA, mostra os botões normais de voto e denúncia -->
                            @auth
                                <div class="d-flex gap-2 align-items-center">
                                    @php
                                        // 🎫 Ticket #012: Verifica se o usuário já votou
                                        $jaVotou = $pergunta->votos->contains(auth()->id());
                                    @endphp
                                    
                                    <!-- 🎫 Ticket #012: Botão de Voto -->
                                    <form action="{{ route('perguntas.votar', $pergunta) }}" method="POST" class="m-0">
                                        @csrf
                                        <button type="submit" class="btn btn-sm fw-bold {{ $jaVotou ? 'btn-primary' : 'btn-outline-primary' }}">
                                            👍 {{ $pergunta->votos_count }} {{ $jaVotou ? 'Votado' : 'Votar' }}
                                        </button>
                                    </form>

                                    <!-- 🎫 Ticket #016: Botão de Denunciar -->
                                    <form action="{{ route('perguntas.moderar', $pergunta) }}" method="POST" class="m-0">
                                        @csrf
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="motivo" class="form-control bg-dark text-white border-secondary" placeholder="Motivo..." required minlength="10" style="max-width: 110px;">
                                            <button class="btn btn-outline-danger" type="submit" title="Denunciar Pergunta">🚨</button>
                                        </div>
                                    </form>
                                </div>
                            @endauth
                        @else
                            <!-- Se a pergunta NÃO for pública (só o admin vê), mostra os botões de aprovação -->
                            @if(auth()->check() && auth()->id() === $evento->user_id)
                                <div class="d-flex gap-2 align-items-center">
                                    <span class="text-danger fw-bold me-2">⚠️ Aguardando:</span>
                                    
                                    <form action="{{ route('perguntas.updateStatus', $pergunta) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="aprovado">
                                        <button type="submit" class="btn btn-sm btn-primary fw-bold">Aprovar</button>
                                    </form>

                                    <form action="{{ route('perguntas.updateStatus', $pergunta) }}" method="POST" class="m-0">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejeitado">
                                        <button type="submit" class="btn btn-sm btn-danger fw-bold">Rejeitar</button>
                                    </form>
                                </div>
                            @endif
                        @endif

                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-dark text-center p-4">
                Nenhuma pergunta enviada ainda. Seja o primeiro!
            </div>
        @endforelse

        <!-- 🎫 Ticket #002: Renderização dos Botões de Paginação -->
        @if(method_exists($perguntas, 'links'))
            <div class="d-flex justify-content-center mt-4">
                {{ $perguntas->links() }} <!-- Adicionado o links() aqui -->
            </div>
        @endif
    </div>
</div>
@endsection