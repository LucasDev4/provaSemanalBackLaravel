<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Storage;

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
        "ativo",
        "imagem_path",
        "oculto",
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
    protected function imagemUrl(): Attribute
    {
        return Attribute::make(
            get: fn($value, $attributes) =>
            !empty($attributes['imagem_path'])
            ? Storage::url($attributes['imagem_path'])
            : asset('images/sem-imagem.png'),
        );
    }
    public function scopeOcultos($query)
    {
        return $query->where('oculto', true);
    }
    public function scopeVisiveis($query)
    {
        return $query->where('oculto', false);
    }
}
