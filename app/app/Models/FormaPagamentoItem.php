<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormaPagamentoItem extends Model
{
    protected $table = 'forma_pagamento_itens';
    protected $fillable = ['forma_pagamento_id', 'porcentagem', 'dia'];
}
