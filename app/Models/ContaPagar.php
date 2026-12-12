<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContaPagar extends Model
{
    protected $table = 'contas_pagar';
    protected $guarded = [];
    protected $casts = ['data_vencimento' => 'date', 'data_pagamento' => 'date'];

    public function fornecedor() { return $this->belongsTo(Fornecedor::class); }
    public function compra() { return $this->belongsTo(Compra::class); }
}
