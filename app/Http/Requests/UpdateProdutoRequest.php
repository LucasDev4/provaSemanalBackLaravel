<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProdutoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $produtoId = $this->route("produto")->id;

        return [
            'sku' => "required|string|size:8|unique:produtos,sku,{$produtoId}",
            'nome' => 'required|string|max:255',
            'nome_en' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'descricao_en' => 'nullable|string',
            'marca' => 'required|string',
            'peso_bruto' => 'nullable|numeric',
            'peso_liquido' => 'nullable|numeric',
            'unidade_peso' => 'required|string',
            'fornecedor_id' => 'required|exists:fornecedors,id',
            "ativo" => "boolean",
        ];
    }
}
