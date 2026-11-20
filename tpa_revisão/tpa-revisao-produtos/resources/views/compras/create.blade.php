@extends('layouts.app')

@section('title', 'Fazer uma Compra')

@section('content')
<div class="card shadow-sm p-4 mb-4">
    <h3 class="fw-bold mb-4">Fazer Pedido</h3>

    <form action="{{ route('compras.store') }}" method="POST">
        @csrf
        <div class="table-responsive">
            <table class="table table-dark table-hover align-middle">
                <thead>
                    <tr>
                        <th>Produto</th>
                        <th>Preço</th>
                        <th style="width: 150px;">Quantidade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produtos as $produto)
                        <tr>
                            <td>{{ $produto->nome }} ({{ $produto->estoque }} em estoque)</td>
                            <td>R$ {{ number_format($produto->preco, 2, ',', '.') }}</td>
                            <td>
                                <!-- O nome do input é um array usando o ID do produto como chave -->
                                <input type="number" 
                                       name="quantidades[{{ $produto->id }}]" 
                                       class="form-control" 
                                       value="0" 
                                       min="0" 
                                       max="{{ $produto->estoque }}">
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-primary mt-3">Finalizar Compra</button>
    </form>
</div>
@endsection