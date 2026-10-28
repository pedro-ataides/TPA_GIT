@extends('layouts.app')

@section('title', 'Criar Evento — FalaQ')

@section('content')
<div class="row">
    <!-- Formulário de envio de Evento -->
    <div class="col-md-5 mb-4">
        <div class="card shadow-sm p-3">
            <h4 class="fw-bold mb-3">💬 Faça sua Pergunta</h4>
            <form action="{{ route('eventos.store') }}" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="titulo" class="form-label text-secondary">Titulo do Evento</label>
                    <!-- 🎫 Ticket #008: old() e borda vermelha -->
                    <input type="text" name="titulo" id="titulo" value="{{ old('titulo') }}"
                           class="form-control bg-dark text-white border-secondary @error('titulo') border-red-500 @enderror">
                    
                    <!-- 🎫 Ticket #008: mensagem de erro -->
                    @error('titulo')
                        <span class="text-red-500 small fw-bold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="descricao" class="form-label text-secondary">Descrição do Evento</label>
                    <!-- Corrigido para textarea e adicionado old() e borda vermelha -->
                    <textarea name="descricao" id="descricao" rows="4" 
                              class="form-control bg-dark text-white border-secondary @error('descricao') border-red-500 @enderror">{{ old('descricao') }}</textarea>
                    
                    <!-- 🎫 Ticket #008: mensagem de erro -->
                    @error('descricao')
                        <span class="text-red-500 small fw-bold">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="data_evento" class="form-label text-secondary">Data</label>
                    <!-- 🎫 Ticket #008: old() e borda vermelha -->
                    <input type="date" name="data_evento" id="data_evento" value="{{ old('data_evento') }}"
                           class="form-control bg-dark text-white border-secondary @error('data_evento') border-red-500 @enderror">
                    
                    <!-- 🎫 Ticket #008: mensagem de erro -->
                    @error('data_evento')
                        <span class="text-red-500 small fw-bold">{{ $message }}</span>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary w-100 fw-bold">Criar Evento</button>
            </form>
        </div>
    </div>
</div>
@endsection