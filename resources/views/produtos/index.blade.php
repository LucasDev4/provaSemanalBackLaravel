<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'index produtos') }}</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 20px;
        }

        .card {
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            width: 250px;
            height: auto;
            border-radius: 12px;
            box-shadow: 2px 4px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
        }

        .itens {
            font-size: 12px;
        }
    </style>
</head>

<body>
    <h1>Ativos</h1>
    <section class="container">
        @foreach ($visiveis as $p)
            <div class="card">
                <img src="{{ $p->imagem_url }}" alt="{{ $p->nome }}" width="150">
                <p class="itens">Nome: {{ $p->nome }}</p>
                <p class="itens">Nome em inglês: {{ $p->nome_en }}</p>
                <p class="itens">Descricação: {{ $p->descricao }}</p>
                <p class="itens">Descrição em inglês: {{ $p->descricao_en }}</p>
                <p class="itens">SKU: {{ $p->sku }}</p>
                <p class="itens">Marca: {{ $p->marca }}</p>
                <p class="itens">Peso bruto: {{ $p->peso_bruto }}</p>
                <p class="itens">Peso liquido: {{ $p->peso_liquido }}</p>
                <p class="itens">Unidade de peso: {{ $p->unidade_peso }}</p>
                <p class="itens">Fornecedor: {{ $p->fornecedor_id }}</p>

                <div class="acoes">
                    <a href="{{ route("produtos.edit", $p->id) }}"></a>
                    <form action="{{ route('produtos.ocultar', $p) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button>Ocultar</button>
                    </form>
                </div>
            </div>
        @endforeach
    </section>

    <h1>Ocultos</h1>
    <section class="container">
        @foreach ($ocultos as $p)
            <div class="card">
                <img src="{{ $p->imagem_url }}" alt="{{ $p->nome }}" width="150">
                <p class="itens">Nome: {{ $p->nome }}</p>
                <p class="itens">Nome em inglês: {{ $p->nome_en }}</p>
                <p class="itens">Descricação: {{ $p->descricao }}</p>
                <p class="itens">Descrição em inglês: {{ $p->descricao_en }}</p>
                <p class="itens">SKU: {{ $p->sku }}</p>
                <p class="itens">Marca: {{ $p->marca }}</p>
                <p class="itens">Peso bruto: {{ $p->peso_bruto }}</p>
                <p class="itens">Peso liquido: {{ $p->peso_liquido }}</p>
                <p class="itens">Unidade de peso: {{ $p->unidade_peso }}</p>
                <p class="itens">Fornecedor: {{ $p->fornecedor_id }}</p>

                <div class="acoes">
                    <a href="{{ route("produtos.edit", $p->id) }}"></a>
                    <form action="{{ route('produtos.ocultar', $p) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <button>Mostrar</button>
                    </form>
                    @if($p->oculto)
                        <form action="{{ route('produtos.destroy', $p) }}" method="POST">
                            @csrf
                            @method('DELETE')

                            <button type="submit">
                                Excluir permanentemente
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endforeach
    </section>
    <a href="/produtos/create">Criar mais produtos</a>

</body>

</html>