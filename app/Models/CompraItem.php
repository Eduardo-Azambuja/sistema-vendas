<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraItem extends Model
{
    protected $table = 'compra_itens';
    protected $guarded = [];

    public function compra() { return $this->belongsTo(Compra::class); }
    public function produto() { return $this->belongsTo(Produto::class); }
}
