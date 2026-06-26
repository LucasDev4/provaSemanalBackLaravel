<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'create produtos') }}</title>
    <link rel="stylesheet" href="style.css">
    <style>
        * {
            padding: 0;
            margin: 0;
            box-sizing: border-box;
        }

        form {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            gap: 10px;
        }

        form input,
        textarea {
            width: 400px;
            height: 50px;
        }
    </style>
</head>

<body>
    <form action="{{ route('produtos.store') }}" method="post" enctype="multipart/form-data">
        @csrf
        @method("POST")


        <label for="imagem">Imagem do produto:</label>
        <input type="file" name="imagem_path" accept="image/*">
        <label for="nome">Nome do produto:</label>
        <input type="text" value="{{ old("nome") }}" required placeholder="Digite o nome do produto" name="nome">
        @error("nome")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="nome_en">Nome do produto em inglês:</label>
        <input type="text" value="{{ old("nome_en") }}" required placeholder="Digite o nome do produto em inglês"
            name="nome_en">
        @error("nome-en")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="descricao">Descricação do produto:</label>
        <textarea name="descricao" value="{{ old("descricao") }}"></textarea>
        @error("descricao")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="descricao_en">Descricação do produto em inglês:</label>
        <textarea name="descricao_en" value="{{ old("descricao_en") }}"></textarea>
        @error("descricao-en")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="sku">Digite o codigo SKU do produto:</label>
        <input type="text" value="{{ old("sku") }}" required placeholder="Inserir o SKU" name="sku">
        @error("sku")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="marca">Digite a marca do produto:</label>
        <input type="text" value="{{ old("marca") }}" required placeholder="Inserir a marca" name="marca">
        @error("marca")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="peso_bruto">Digite o peso bruto do produto:</label>
        <input type="number" value="{{ old("peso_bruto") }}" required placeholder="Inserir o peso bruto do produto"
            name="peso_bruto">
        @error("peso_bruto")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="peso_liquido">Digite o peso liquido do produto:</label>
        <input type="number" value="{{ old("peso_liquido") }}" required placeholder="Inserir o peso liquido do produto"
            name="peso_liquido">
        @error("peso_liquido")
            <p style="color: red;">{{ $message }}</p>
        @enderror

        <select name="unidade_peso" value="{{ old("unidade_peso") }}">
            <option value="kg">KG</option>
            <option value="libra">Libra</option>
        </select>
        @error("unidade_peso")
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <select name="fornecedor_id">
            @foreach($fornecedores as $fornecedor)
                <option value="{{ $fornecedor->id }}">
                    {{ $fornecedor->razao_social }}
                </option>
            @endforeach
        </select>

        @error('fornecedor_id')
            <p style="color: red;">{{ $message }}</p>
        @enderror
        <button type="submit">Enviar</button>
    </form>
    <a href="/produtos/">Ver produtos</a>

</body>

</html>