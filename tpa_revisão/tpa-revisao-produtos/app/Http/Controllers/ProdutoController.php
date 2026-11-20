<?php

namespace App\Http\Controllers;

use App\Models\Produto;
use App\Http\Requests\StoreProdutoRequest; // <-- Importante
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;       // <-- Importante

class ProdutoController extends Controller
{
    public function index()
    {
        $produtos = Produto::with('vendedor')->orderBy('nome')->get();
        return view('produtos.index', compact('produtos'));
    }

    public function create()
    {
        return view('produtos.create');
    }

    public function store(StoreProdutoRequest $request)
    {
        // 1. Pega apenas os dados validados
        $dados = $request->validated();

        // 2. Adiciona o ID do vendedor logado (para não dar erro de banco)
        $dados['vendedor_id'] = Auth::id();

        // 3. Cria o produto no banco
        Produto::create($dados);

        // 4. Redireciona de volta para a listagem com mensagem de sucesso
        return redirect()->route('produtos.index')
            ->with('sucesso', 'Produto cadastrado com sucesso!');
    }
}