<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'editar produtos') }}</title>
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
    <form action="{{ route('fornecedor.update', $fornecedor->id) }}" method="post">
        @csrf
        @method("PUT")
        <label for="razao_social">Razão social:</label>
        <input type="text" value="{{ old('razao_social', $fornecedor->razao_social) }}" required
            placeholder="Digite a razão social" name="razao_social">
        @error("razao_social")
            <p>{{ $message }}</p>
        @enderror

        <label for="endereco">Endereço:</label>
        <input type="text" value="{{ old('endereco', $fornecedor->endereco) }}" required placeholder="Digite seu endereço" name="endereco">
        @error("endereco")
            <p>{{ $message }}</p>
        @enderror

        <label for="telefone">Digite seu telefone:</label>
        <input type="tel" value="{{ old('telefone', $fornecedor->telefone) }}" required placeholder="Inserir seu numero de telefone"
            name="telefone">
        @error("telefone")
            <p>{{ $message }}</p>
        @enderror

        <label for="email">Digite seu email:</label>
        <input type="email" value="{{ old('email', $fornecedor->email) }}" required placeholder="Inserir seu email" name="email">
        @error("email")
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Enviar</button>
    </form>
    <a href="/fornecedor/">Ver fonecedores</a>
</body>

</html>