@extends('layouts.app')

@section('title', 'Minhas Compras')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h2 class="fw-bold mb-4">Minhas Compras</h2>

        @forelse ($vendas as $venda)
            <div class="card shadow-sm mb-4">
                <div class="card-header border-bottom border-secondary d-flex justify-content-between align-items-center" style="background-color: #1a1d27;">
                    <h5 class="mb-0 text-light">Pedido #{{ $venda->id }}</h5>
                    <small class="text-secondary">Realizado em {{ $venda->created_at->format('d/m/Y às H:i') }}</small>
                </div>
                <div class="card-body p-0">
                    <table class="table table-dark table-hover mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Produto</th>
                                <th>Qtd</th>
                                <th>Preço Unitário</th>
                                <th class="pe-4 text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $totalVenda = 0; @endphp
                            @foreach ($venda->produtos as $produto)
                                @php
                                    // Calcula o subtotal (quantidade na pivô * preço na pivô)
                                    $subtotal = $produto->pivot->quantidade * $produto->pivot->preco_unitario;
                                    $totalVenda += $subtotal;
                                @endphp
                                <tr>
                                    <td class="ps-4">{{ $produto->nome }}</td>
                                    <td>{{ $produto->pivot->quantidade }}</td>
                                    <td>R$ {{ number_format($produto->pivot->preco_unitario, 2, ',', '.') }}</td>
                                    <td class="pe-4 text-end">R$ {{ number_format($subtotal, 2, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="3" class="text-end border-bottom-0">Total do Pedido:</th>
                                <th class="text-end pe-4 border-bottom-0 text-success fs-5">R$ {{ number_format($totalVenda, 2, ',', '.') }}</th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        @empty
            <div class="card shadow-sm p-5 text-center text-secondary">
                <h4>Você ainda não fez nenhuma compra.</h4>
                <p class="mb-4">Que tal dar uma olhada nos nossos produtos?</p>
                <div>
                    <a href="{{ route('produtos.index') }}" class="btn btn-primary">Ver Produtos</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection