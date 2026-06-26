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
        form input,textarea{
            width: 400px;
            height: 50px;
        }

    </style>
</head>

<body>
    <form action="/produtos/{{ $produto->id }}" method="post">
        @csrf
        @method("PUT")
        <label for="nome">Nome do produto:</label>
        <input type="text" required placeholder="Digite o nome do produto" name="nome">
        @error("nome")
            <p>{{ $message }}</p>
        @enderror

        <label for="nome-en">Nome do produto em inglês:</label>
        <input type="text" required placeholder="Digite o nome do produto em inglês" name="nome-en">
        @error("nome-en")
            <p>{{ $message }}</p>
        @enderror

        <label for="descricao">Descricação do produto:</label>
        <textarea name="descricao"></textarea>
        @error("descricao")
            <p>{{ $message }}</p>
        @enderror

        <label for="descricao-en">Descricação do produto em inglês:</label>
        <textarea name="descricao-en"></textarea>
        @error("descricao-en")
            <p>{{ $message }}</p>
        @enderror

        <label for="sku">Digite o codigo SKU do produto:</label>
        <input type="text" required placeholder="Inserir o SKU" name="sku">
        @error("sku")
            <p>{{ $message }}</p>
        @enderror

        <label for="marca">Digite a marca do produto:</label>
        <input type="text" required placeholder="Inserir a marca" name="marca">
        @error("marca")
            <p>{{ $message }}</p>
        @enderror

        <label for="peso_bruto">Digite o peso bruto do produto:</label>
        <input type="number" required placeholder="Inserir o peso bruto do produto" name="peso_bruto">
        @error("peso_bruto")
            <p>{{ $message }}</p>
        @enderror

        <label for="peso_liquido">Digite o peso liquido do produto:</label>
        <input type="number" required placeholder="Inserir o peso liquido do produto" name="peso_liquido">
        @error("peso_liquido")
            <p>{{ $message }}</p>
        @enderror

        <select name="unidade_peso">
            <option value="kg">KG</option>
            <option value="libra">Libra</option>
        </select>
        @error("unidade_peso")
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Enviar</button>
    </form>
</body>

</html>