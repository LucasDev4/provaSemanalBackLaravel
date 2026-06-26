<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class VerificarAuthController extends Controller
{
    public function showLogin()
    {
        return view("admin.login");
    }

    public function login(Request $request)
    {
        $request->validate([
            "passphrase" => "required|string"
        ]);

        if ($request->input("passphrase") === config("admin.passphrase")) {
            session()->put("admin_autenticado", true);

            return redirect()->route("produtos.create")
                ->with("sucesso", "Bem vindo ao painel administrativo");
        }

        return back()->withErrors([
            "passphrase" => "Senha incorreta"
        ]);
    }

    public function logout(Request $request)
    {
        session()->forget("admin_autenticado");

        return redirect()->route("admin.login")
            ->with("sucesso", "Bem vindo ao painel administrativo");

    }
}
