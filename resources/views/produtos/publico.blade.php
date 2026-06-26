<!DOCTYPE html>
<html lang="{{ $lang }}">

<head>
    <meta charset="UTF-8">
    <title>{{ $produto->nome }}</title>
</head>

<body>

    @if($lang == 'en')
        {{ $produto->nome_en }}
    @else
        {{ $produto->nome }}
    @endif
    <h3>Fornecedor</h3>
    <p>{{ $produto->fornecedor->razao_social }}</p>

    <h3>SKU</h3>
    <p>{{ $produto->sku }}</p>

    @if($lang == 'en')
        {{ $produto->descricao_en }}
    @else
        {{ $produto->descricao }}
    @endif

    @if($produto->imagem_path)
        <img src="{{ $produto->imagem_url }}" width="250">
    @else
        <img src="{{ asset('images/placeholder.png') }}" width="250">
    @endif

    <p>
        Peso bruto:
        {{ $produto->peso_bruto }}
        {{ $produto->unidade_peso }}
    </p>

    <p>
        Peso líquido:
        {{ $produto->peso_liquido }}
        {{ $produto->unidade_peso }}
    </p>

    <a href="?lang=pt">Português</a>

    <a href="?lang=en">English</a>
</body>

</html>