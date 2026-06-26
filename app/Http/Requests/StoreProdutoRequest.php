<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreProdutoRequest extends FormRequest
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
        return [
            'sku' => 'required|string|size:8|unique:produtos,sku',
            'nome' => 'required|string|max:255',
            'nome_en' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'descricao_en' => 'nullable|string',
            'marca' => 'required|string',
            'peso_bruto' => 'nullable|numeric',
            'peso_liquido' => 'nullable|numeric',
            'unidade_peso' => 'required|string',
            'imagem_path' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:min_width=100,min_height=100'
            ],
            'fornecedor_id' => 'required|exists:fornecedors,id'
        ];
    }

    public function messages(): array
    {
        return [
            'imagem_path.imagem' => 'O arquivo enviado deve ser uma imagem.',
            'imagem_path.mimes' => 'A imagem deve ser JPG, JPEG, PNG ou WEBP',
            'imagem_path.max' => 'A imagem deve ter o tamanho maximo de 2MB',
            'imagem.dimensions' => 'A imagem deve ter pelo menos 100x100 pixels.'
        ];
    }
}
