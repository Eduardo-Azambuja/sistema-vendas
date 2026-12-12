<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venda extends Model
{
    protected $table = 'vendas';
    protected $guarded = [];
    protected $casts = ['data' => 'date'];

    public function cliente() { return $this->belongsTo(Cliente::class); }
    public function formaPagamento() { return $this->belongsTo(FormaPagamento::class); }
    public function itens() { return $this->hasMany(VendaItem::class); }
    public function contasReceber() { return $this->hasMany(ContaReceber::class); }
}
