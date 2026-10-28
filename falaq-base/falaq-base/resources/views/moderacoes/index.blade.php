@extends('layouts.app')

@section('content')
<div class="container mx-auto p-4">
    
    <!-- Cabeçalho e Botão Voltar -->
    <div class="mb-4">
        <h1 class="text-2xl font-bold text-white mb-2">Fila de Moderação</h1>
        <p class="text-sm text-gray-200 mb-2">Evento: {{ $evento->titulo }}</p>
        <a href="{{ route('eventos.show', $evento->id) }}" class="text-blue-600 hover:text-blue-700 text-sm font-bold transition">
            &larr; Voltar para o Evento
        </a>
    </div>

    <!-- Mensagem de Sucesso -->
    @if(session('sucesso'))
        <div class="bg-gray-800 text-white p-3 rounded-md mb-4 shadow-sm border border-gray-700">
            {{ session('sucesso') }}
        </div>
    @endif

    <!-- Lista de Moderações -->
    @if($moderacoes->isEmpty())
        <div class="bg-gray-800 border border-gray-700 p-6 rounded-md shadow-sm text-center">
            <p class="text-gray-200">Nenhuma denúncia pendente para este evento.</p>
        </div>
    @else
        <div class="bg-gray-800 rounded-md shadow-md border border-gray-700 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-gray-900 text-gray-200 border-b border-gray-700">
                    <tr>
                        <th class="p-4 font-bold text-sm">Pergunta / Motivo</th>
                        <th class="p-4 font-bold text-sm text-center">Status</th>
                        <th class="p-4 font-bold text-sm text-center">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($moderacoes as $moderacao)
                        <tr class="border-b border-gray-700 hover:bg-gray-700 transition">
                            <!-- Coluna da Pergunta e Motivo -->
                            <td class="p-4">
                                <p class="font-bold text-white mb-2 text-lg">
                                    "{{ $moderacao->pergunta->texto }}"
                                </p>
                                <p class="text-sm text-red-500 mb-1">
                                    <strong>Motivo da denúncia:</strong> {{ $moderacao->motivo }}
                                </p>
                                <p class="text-sm text-gray-400">
                                    Autor da pergunta: {{ $moderacao->pergunta->user->name ?? 'Desconhecido' }}
                                </p>
                            </td>

                            <!-- Coluna de Status -->
                            <td class="p-4 text-center">
                                @if($moderacao->status === 'analisando')
                                    <span class="bg-yellow-600 text-white px-2 py-1 rounded text-sm">Analisando</span>
                                @else
                                    <span class="text-sm font-bold text-gray-300">{{ ucfirst($moderacao->status) }}</span>
                                @endif
                            </td>

                            <!-- Coluna de Ações (Aceitar / Rejeitar Denúncia) -->
                            <td class="p-4 text-center">
                                @if($moderacao->status === 'analisando')
                                    <div class="mt-1 flex flex-col gap-2">
                                        <!-- Formulário de Aceitar Denúncia (Apaga a pergunta) -->
                                        <form action="{{ route('moderacoes.updateStatus', $moderacao->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="aprovado">
                                            <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded text-sm font-bold border-0 w-full hover:bg-red-700 transition" onclick="return confirm('Tem certeza? Isso apagará a pergunta permanentemente!')">
                                                Aceitar (Apagar Pergunta)
                                            </button>
                                        </form>

                                        <!-- Formulário de Rejeitar Denúncia (Mantém a pergunta) -->
                                        <form action="{{ route('moderacoes.updateStatus', $moderacao->id) }}" method="POST" class="m-0">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="rejeitado">
                                            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded text-sm font-bold border-0 w-full hover:bg-blue-700 transition">
                                                Rejeitar (Manter Pergunta)
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">Resolvido</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Paginação -->
        <div class="mt-4 text-white">
            {{ $moderacoes->links() }}
        </div>
    @endif

</div>
@endsection