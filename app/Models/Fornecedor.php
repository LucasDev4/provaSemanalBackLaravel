<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fornecedor extends Model
{
    protected $fillable = [
        "razao_social",
        "endereco",
        "telefone",
        "email",
        "ativo"
    ];

    public function produtos()
    {
        return $this->hasMany(Produto::class);
    }
    public function scopeAtivos($query)
    {
        return $query->where('ativo', true);
    }
    public function scopeDesativados($query)
    {
        return $query->where('ativo', false);
    }
}
