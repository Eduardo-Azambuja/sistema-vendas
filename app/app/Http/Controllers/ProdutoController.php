<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Produto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    private function regras(): array
    {
        return [
            'descricao' => 'required|string|max:255',
            'valor_compra' => 'required|numeric|min:0',
            'categoria_id' => 'required|exists:categorias,id',
            'quantidade_estoque' => 'required|integer|min:0',
            'foto' => 'nullable|image|max:2048',
        ];
    }

    public function index()
    {
        return view('produtos.index', ['produtos' => Produto::with('categoria')->orderBy('descricao')->paginate(10)]);
    }

    public function create()
    {
        return view('produtos.form', ['categorias' => Categoria::orderBy('descricao')->get()]);
    }

    public function store(Request $request)
    {
        $dados = $request->validate($this->regras());
        if ($request->hasFile('foto')) {
            $dados['foto'] = $request->file('foto')->store('produtos', 'public');
        }
        Produto::create($dados);
        return redirect()->route('produtos.index')->with('success', 'Produto cadastrado.');
    }

    public function edit(Produto $produto)
    {
        return view('produtos.form', ['item' => $produto, 'categorias' => Categoria::orderBy('descricao')->get()]);
    }

    public function update(Request $request, Produto $produto)
    {
        $dados = $request->validate($this->regras());
        if ($request->hasFile('foto')) {
            if ($produto->foto) Storage::disk('public')->delete($produto->foto);
            $dados['foto'] = $request->file('foto')->store('produtos', 'public');
        }
        $produto->update($dados);
        return redirect()->route('produtos.index')->with('success', 'Produto atualizado.');
    }

    public function destroy(Produto $produto)
    {
        if (\DB::table('compra_itens')->where('produto_id', $produto->id)->exists()
            || \DB::table('venda_itens')->where('produto_id', $produto->id)->exists()) {
            return back()->with('error', 'Produto já movimentado em compras/vendas; não é possível excluir.');
        }
        if ($produto->foto) Storage::disk('public')->delete($produto->foto);
        $produto->delete();
        return back()->with('success', 'Produto excluído.');
    }
}
