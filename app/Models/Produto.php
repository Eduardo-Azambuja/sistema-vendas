<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $table = 'produtos';
    protected $fillable = ['descricao', 'valor_compra', 'categoria_id', 'quantidade_estoque', 'foto'];

    // Regra do PDF: valor de venda = valor de compra + margem de lucro da categoria.
    // Recalculado SEMPRE que o produto é salvo (cadastro, compra, mudança de margem).
    protected static function booted(): void
    {
        static::saving(function (Produto $p) {
            $margem = Categoria::findOrFail($p->categoria_id)->margem_lucro;
            $p->valor_venda = round($p->valor_compra * (1 + $margem / 100), 2);
        });
    }

    public function categoria() { return $this->belongsTo(Categoria::class); }
}
