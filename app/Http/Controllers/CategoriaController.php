<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CategoriaController extends Controller
{
    public function index()
    {
        return view('categorias.index', ['categorias' => Categoria::orderBy('descricao')->paginate(10)]);
    }

    public function create() { return view('categorias.form'); }

    public function store(Request $request)
    {
        Categoria::create($request->validate([
            'descricao' => 'required|string|max:255',
            'margem_lucro' => 'required|numeric|min:0|max:1000',
        ]));
        return redirect()->route('categorias.index')->with('success', 'Categoria criada.');
    }

    public function edit(Categoria $categoria) { return view('categorias.form', ['item' => $categoria]); }

    public function update(Request $request, Categoria $categoria)
    {
        $categoria->update($request->validate(['descricao' => 'required|string|max:255']));
        return redirect()->route('categorias.index')->with('success', 'Categoria atualizada.');
    }

    public function destroy(Categoria $categoria)
    {
        if ($categoria->produtos()->exists()) {
            return back()->with('error', 'Há produtos nesta categoria; não é possível excluir.');
        }
        $categoria->delete();
        return back()->with('success', 'Categoria excluída.');
    }

    // Opção pedida no PDF: alterar a margem e reprecificar todos os produtos da categoria.
    public function atualizarMargem(Request $request, Categoria $categoria)
    {
        $dados = $request->validate(['margem_lucro' => 'required|numeric|min:0|max:1000']);

        DB::transaction(function () use ($categoria, $dados) {
            $categoria->update($dados);
            // save() dispara o evento "saving" do Produto, que recalcula valor_venda
            $categoria->produtos->each->save();
        });

        return back()->with('success', "Margem alterada; preço de venda de {$categoria->produtos->count()} produto(s) recalculado.");
    }
}
