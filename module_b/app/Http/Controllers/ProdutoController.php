<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProdutoRequest;
use App\Http\Requests\UpdateProdutoRequest;
use App\Models\Fornecedor;
use App\Models\Produto;

class ProdutoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $produtos = Produto::with('fornecedor')->paginate(10);

        $ativos = Produto::whereHas('fornecedor', function ($query) {
            $query->where('ativo', true);
        })->ativos()->with("fornecedor")->paginate(10);
        $desativados = Produto::whereHas('fornecedor', function ($query) {
            $query->where('ativo', true);
        })->desativados()->with("fornecedor")->paginate(10);

        return view("produtos.index", compact('produtos', "ativos", "desativados"));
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
        Produto::create($request->validated());
        return redirect()->route("produtos.index")->with("sucesso", "produto criado com sucesso");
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
        $produto->update($request->validated());
        return redirect()->route("produtos.index")->with("sucesso", "produto atualizado com sucesso");

    }

    /**
     * Remove the specified resource from storage.
     */
    public function toggle(Produto $produto)
    {
        $produto->update([
            "ativo" => !$produto->ativo
        ]);
        return back()->with("sucesso", "Status atualizado");
    }
}
