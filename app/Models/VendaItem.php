<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VendaItem extends Model
{
    protected $table = 'venda_itens';
    protected $guarded = [];

    public function venda() { return $this->belongsTo(Venda::class); }
    public function produto() { return $this->belongsTo(Produto::class); }
}
