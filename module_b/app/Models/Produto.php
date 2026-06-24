<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produto extends Model
{
    protected $fillable = [
        "fornecedor_id",
        "nome",
        "nome_en",
        "descricao",
        "descricao_en",
        "sku",
        "marca",
        "peso_bruto",
        "peso_liquido",
        "unidade_peso",
        "ativo"
    ];

    public function fornecedor()
    {
        return $this->belongsTo(Fornecedor::class);
    }
    public function scopeAtivos($query)
    {
        return $query->where("ativo", true);
    }
    public function scopeDesativados($query)
    {
        return $query->where("ativo", false);
    }
}
