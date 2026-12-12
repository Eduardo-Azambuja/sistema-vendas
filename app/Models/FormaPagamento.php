<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagamento extends Model
{
    protected $table = 'formas_pagamento';
    protected $fillable = ['descricao', 'numero_parcelas'];

    public function itens() { return $this->hasMany(FormaPagamentoItem::class)->orderBy('dia'); }
}
