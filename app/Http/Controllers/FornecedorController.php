<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFornecedorRequest;
use App\Http\Requests\UpdateFornecedorRequest;
use App\Models\Fornecedor;
use Illuminate\Http\Request;

class FornecedorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $ativos = Fornecedor::ativos()->with('produtos')->paginate(10);
        $inativos = Fornecedor::desativados()->with('produtos')->paginate(10);
        return view("fornecedor.index", compact('ativos', "inativos"));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view("fornecedor.create");
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreFornecedorRequest $request)
    {
        Fornecedor::create($request->validated());
        return redirect()->route("fornecedor.index")->with("sucesso", "fornecedor criado com sucesso");
    }

    /**
     * Display the specified resource.
     */
    public function show(Fornecedor $fornecedor)
    {
        $fornecedor->load("produtos");
        return view("fornecedor.show", compact("fornecedor"));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Fornecedor $fornecedor)
    {
        return view("fornecedor.edit", compact("fornecedor"));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateFornecedorRequest $request, Fornecedor $fornecedor)
    {
        $fornecedor->update($request->validated());
        return redirect()->route("fornecedor.index")->with("sucesso", "fornecedor atualizado com sucesso");
    }
    /**
     * Remove the specified resource from storage.
     */
    public function toggle(Fornecedor $fornecedor)
    {
        $novoStatus = !$fornecedor->ativo;

        $fornecedor->update([
            'ativo' => $novoStatus
        ]);

        $fornecedor->produtos()->update([
            'oculto' => !$novoStatus
        ]);

        return back()->with('sucesso', 'Status atualizado');
    }
}
