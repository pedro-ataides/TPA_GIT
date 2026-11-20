<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Models\Venda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CompraController extends Controller
{
    
    public function index()
    {
        
        $vendas = Venda::with('produtos')
            ->where('cliente_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('compras.index', compact('vendas'));
    }

    public function create()
    {
        $produtos = Produto::orderBy('nome')->get();
        return view('compras.create', compact('produtos'));
    }

    
    public function store(Request $request)
    {
        $quantidades = $request->input('quantidades', []);
        $itensParaComprar = [];
        $errosEstoque = [];

        
        foreach ($quantidades as $produto_id => $qtd) {
            if ($qtd > 0) {
                $produto = Produto::find($produto_id);
                
                if ($produto) {
                    
                    if ($qtd > $produto->estoque) {
                        $errosEstoque[] = "O produto '{$produto->nome}' só tem {$produto->estoque} em estoque.";
                    } else {
                        
                        $itensParaComprar[] = [
                            'produto' => $produto,
                            'quantidade' => $qtd
                        ];
                    }
                }
            }
        }

        
        if (count($errosEstoque) > 0) {
            return redirect()->back()->withErrors($errosEstoque)->withInput();
        }

        
        if (count($itensParaComprar) === 0) {
            return redirect()->back()->withErrors(['Selecione pelo menos um produto para comprar.']);
        }

        
        $venda = Venda::create([
            'cliente_id' => Auth::id()
        ]);

        
        foreach ($itensParaComprar as $item) {
            $venda->produtos()->attach($item['produto']->id, [
                'quantidade' => $item['quantidade'],
                'preco_unitario' => $item['produto']->preco
            ]);

            
            $item['produto']->decrement('estoque', $item['quantidade']);
        }

        return redirect()->route('compras.index')->with('sucesso', 'Compra realizada!');
    }
}