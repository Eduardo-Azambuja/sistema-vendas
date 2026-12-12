<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;
use App\Http\Controllers\ContaPagarController;
use App\Http\Controllers\ContaReceberController;
use App\Http\Controllers\FormaPagamentoController;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\RelatorioController;
use App\Http\Controllers\VendaController;
use Illuminate\Support\Facades\Route;

// Tudo aqui exige login (Breeze)
Route::middleware('auth')->group(function () {
    Route::resource('categorias', CategoriaController::class)->except('show');
    Route::patch('categorias/{categoria}/margem', [CategoriaController::class, 'atualizarMargem'])->name('categorias.margem');

    Route::resource('produtos', ProdutoController::class)->except('show');
    Route::resource('fornecedores', FornecedorController::class)->except('show')->parameters(['fornecedores' => 'fornecedor']);
    Route::resource('clientes', ClienteController::class)->except('show');
    Route::resource('formas-pagamento', FormaPagamentoController::class)->except('show')->parameters(['formas-pagamento' => 'formaPagamento']);

    Route::resource('compras', CompraController::class)->only(['index', 'create', 'store', 'show']);
    Route::resource('vendas', VendaController::class)->only(['index', 'create', 'store', 'show']);

    Route::get('contas-pagar', [ContaPagarController::class, 'index'])->name('contas-pagar.index');
    Route::patch('contas-pagar/{contaPagar}/baixar', [ContaPagarController::class, 'baixar'])->name('contas-pagar.baixar');
    Route::get('contas-receber', [ContaReceberController::class, 'index'])->name('contas-receber.index');
    Route::patch('contas-receber/{contaReceber}/baixar', [ContaReceberController::class, 'baixar'])->name('contas-receber.baixar');

    Route::get('relatorios/contas-receber', [RelatorioController::class, 'contasReceber'])->name('relatorios.contas-receber');
});
