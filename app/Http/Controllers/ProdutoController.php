<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Fornecedor;
use App\Models\Produto;
use Illuminate\Support\Facades\Storage;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtos = Produto::with('fornecedor')->paginate(10);

        $visiveis = Produto::visiveis()
            ->whereHas('fornecedor', function ($query) {
                $query->where('ativo', true);
            })
            ->with('fornecedor')
            ->paginate(10);

        $ocultos = Produto::ocultos()
            ->with('fornecedor')
            ->paginate(10);

        return view("produtos.index", compact('produtos', "visiveis", "ocultos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $fornecedores = Fornecedor::all();
        return view("produtos.create", compact('fornecedores'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProdutoRequest $request)
    {
        $dados = $request->validated();

        if ($request->hasFile('imagem_path')) {

            $dados['imagem_path'] = $request->file('imagem_path')
                ->store('produtos', 'public');
        }

        Produto::create($dados);

        return redirect()
            ->route("produtos.index")
            ->with("sucesso", "Produto criado com sucesso");
    }

    /**
     * Display the specified resource.
     */
    public function show(Produto $produto)
    {
        $produto->load("fornecedor");
        return view("produtos.show", compact("produto"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Produto $produto)
    {
        return view("produtos.edit", compact("produto"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProdutoRequest $request, Produto $produto)
    {

        $dados = $request->validated();

        if ($request->hasFile('imagem_path')) {

            if ($produto->imagem_path) {

                Storage::disk('public')
                    ->delete($produto->imagem_path);
            }

            $dados['imagem_path'] =
                $request->file('imagem')
                    ->store('produtos', 'public');
        }

        $produto->update($dados);
        return redirect()->route("produtos.index")->with("sucesso", "produto atualizado com sucesso");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function toggleOculto(Produto $produto)
    {
        $produto->update([
            'oculto' => !$produto->oculto
        ]);

        return back()->with(
            'sucesso',
            'Status alterado com sucesso.'
        );
    }
    public function destroy(Produto $produto)
    {
        if (!$produto->oculto) {

            return back()->with(
                'erro',
                'Somente produtos ocultos podem ser excluídos.'
            );
        }

        if ($produto->imagem_path) {
            Storage::disk('public')->delete($produto->imagem_path);
        }

        $produto->delete();

        return redirect()->route('produtos.index');
    }

    public function publico($sku)
    {
        $produto = Produto::with('fornecedor')
            ->where('sku', $sku)
            ->firstOrFail();

        $lang = request()->get('lang', 'pt');

        return view('produtos.publico', compact(
            'produto',
            'lang'
        ));
    }
}
