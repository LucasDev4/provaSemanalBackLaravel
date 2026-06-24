<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'index fornecedores') }}</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            grid-template-rows: repeat(auto, 1fr);
            gap: 20px;
            padding: 20px;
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
        @foreach ($ativos as $f)
            <div class="card">
                <p>{{ $f->razao_social }}</p>
                <p>{{ $f->endereco }}</p>
                <p>{{ $f->telefone }}</p>
                <p>{{ $f->email }}</p>

                <div class="produtos">
                    <h3>Produtos:</h3>

                    @forelse ($f->produtos as $p)
                        <p>- {{ $p->nome }} (SKU: {{ $p->sku }})</p>
                    @empty
                        <p>-Sem produtos-</p>
                    @endforelse
                </div>

                <div class="acoes">
                    <a href="{{ route('fornecedor.edit', $f->id) }}">Editar</a>

                    <form action="{{ route('fornecedor.toggle', $f->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button>Desativar</button>
                    </form>
                </div>
            </div>
        @endforeach
    </section>

    <hr>

    <h1>Desativados</h1>

    <section class="container">
        @foreach ($inativos as $f)
            <div class="card">
                <p>{{ $f->razao_social }}</p>
                <p>{{ $f->endereco }}</p>
                <p>{{ $f->telefone }}</p>
                <p>{{ $f->email }}</p>

                <div class="produtos">
                    <h3>Produtos:</h3>

                    @forelse ($f->produtos as $p)
                        <p>- {{ $p->nome }}</p>
                    @empty
                        <p>Sem produtos</p>
                    @endforelse
                </div>

                <div class="acoes">
                    <form action="{{ route('fornecedor.toggle', $f->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <button>Ativar</button>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
    <hr>
    <a href="/fornecedor/create">Criar mais fornecedores</a>
</body>

</html>