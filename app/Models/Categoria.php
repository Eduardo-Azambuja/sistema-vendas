<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';
    protected $fillable = ['descricao', 'margem_lucro'];

    public function produtos() { return $this->hasMany(Produto::class); }
}
