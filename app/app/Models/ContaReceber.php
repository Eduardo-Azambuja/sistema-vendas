<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ContaReceber extends Model
{
    protected $table = 'contas_receber';
    protected $guarded = [];
    protected $casts = ['data_vencimento' => 'date', 'data_pagamento' => 'date'];

    public function cliente() { return $this->belongsTo(Cliente::class); }
    public function venda() { return $this->belongsTo(Venda::class); }

    public function getStatusAttribute(): string
    {
        if ($this->data_pagamento) return 'Pago';
        return $this->data_vencimento->lt(today()) ? 'Vencido' : 'A vencer';
    }
}
