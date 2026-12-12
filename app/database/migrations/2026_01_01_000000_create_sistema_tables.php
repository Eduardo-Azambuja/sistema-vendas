<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categorias', function (Blueprint $t) {
            $t->id();
            $t->string('descricao');
            $t->decimal('margem_lucro', 7, 2);
            $t->timestamps();
        });

        Schema::create('produtos', function (Blueprint $t) {
            $t->id();
            $t->string('descricao');
            $t->decimal('valor_compra', 10, 2)->default(0);
            $t->decimal('valor_venda', 10, 2)->default(0);
            $t->foreignId('categoria_id')->constrained('categorias');
            $t->unsignedInteger('quantidade_estoque')->default(0);
            $t->string('foto')->nullable(); // upload de arquivo
            $t->timestamps();
        });

        foreach (['fornecedores', 'clientes'] as $tabela) {
            Schema::create($tabela, function (Blueprint $t) {
                $t->id();
                $t->string('nome');
                $t->string('documento')->unique();
                $t->string('email');
                $t->string('endereco');
                $t->string('telefone');
                $t->timestamps();
            });
        }

        Schema::create('formas_pagamento', function (Blueprint $t) {
            $t->id();
            $t->string('descricao');
            $t->unsignedTinyInteger('numero_parcelas');
            $t->timestamps();
        });

        Schema::create('forma_pagamento_itens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('forma_pagamento_id')->constrained('formas_pagamento')->cascadeOnDelete();
            $t->decimal('porcentagem', 5, 2);
            $t->unsignedInteger('dia'); // dias após a data da compra/venda
            $t->timestamps();
        });

        // ---------- COMPRAS ----------
        Schema::create('compras', function (Blueprint $t) {
            $t->id();
            $t->string('documento');
            $t->foreignId('fornecedor_id')->constrained('fornecedores');
            $t->foreignId('forma_pagamento_id')->constrained('formas_pagamento');
            $t->date('data');
            $t->decimal('valor', 10, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('compra_itens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('compra_id')->constrained('compras')->cascadeOnDelete();
            $t->foreignId('produto_id')->constrained('produtos');
            $t->unsignedInteger('quantidade');
            $t->decimal('valor_unitario', 10, 2);
            $t->decimal('valor_total', 10, 2);
            $t->timestamps();
        });

        Schema::create('contas_pagar', function (Blueprint $t) {
            $t->id();
            $t->string('documento');
            $t->foreignId('fornecedor_id')->constrained('fornecedores');
            $t->foreignId('compra_id')->constrained('compras')->cascadeOnDelete();
            $t->date('data_vencimento');
            $t->decimal('valor', 10, 2);
            $t->date('data_pagamento')->nullable();
            $t->string('situacao')->default('aberta'); // aberta | paga
            $t->timestamps();
        });

        // ---------- VENDAS ----------
        Schema::create('vendas', function (Blueprint $t) {
            $t->id();
            $t->string('documento');
            $t->foreignId('cliente_id')->constrained('clientes');
            $t->foreignId('forma_pagamento_id')->constrained('formas_pagamento');
            $t->date('data');
            $t->decimal('valor', 10, 2)->default(0);
            $t->timestamps();
        });

        Schema::create('venda_itens', function (Blueprint $t) {
            $t->id();
            $t->foreignId('venda_id')->constrained('vendas')->cascadeOnDelete();
            $t->foreignId('produto_id')->constrained('produtos');
            $t->unsignedInteger('quantidade');
            $t->decimal('valor_unitario', 10, 2);
            $t->decimal('valor_total', 10, 2);
            $t->timestamps();
        });

        Schema::create('contas_receber', function (Blueprint $t) {
            $t->id();
            $t->string('documento');
            $t->foreignId('cliente_id')->constrained('clientes');
            $t->foreignId('venda_id')->constrained('vendas')->cascadeOnDelete();
            $t->date('data_vencimento');
            $t->decimal('valor', 10, 2);
            $t->date('data_pagamento')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['contas_receber', 'venda_itens', 'vendas', 'contas_pagar', 'compra_itens', 'compras',
                  'forma_pagamento_itens', 'formas_pagamento', 'clientes', 'fornecedores', 'produtos', 'categorias'] as $t) {
            Schema::dropIfExists($t);
        }
    }
};
