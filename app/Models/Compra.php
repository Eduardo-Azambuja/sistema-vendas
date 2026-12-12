<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compras';
    protected $guarded = [];
    protected $casts = ['data' => 'date'];

    public function fornecedor() { return $this->belongsTo(Fornecedor::class); }
    public function formaPagamento() { return $this->belongsTo(FormaPagamento::class); }
    public function itens() { return $this->hasMany(CompraItem::class); }
    public function contasPagar() { return $this->hasMany(ContaPagar::class); }
}
