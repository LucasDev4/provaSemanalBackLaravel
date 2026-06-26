<?php

use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;
use App\Http\Controllers\VerificarAuthController;
use Illuminate\Support\Facades\Route;

Route::middleware("admin.auth")->group(function () {
    Route::resource("produtos", ProdutoController::class);
    
    Route::resource("fornecedor", FornecedorController::class);

    Route::put('/fornecedor/{fornecedor}/toggle', [FornecedorController::class, 'toggle'])
    ->name('fornecedor.ocultar');

    Route::put("produtos/{produto}/toggle", [ProdutoController::class, "toggleOculto"])
    ->name("produtos.ocultar");

    Route::get('p/{sku}', [ProdutoController::class, 'publico'])
    ->name('produtos.publico');
});

Route::get("/admin/login", [VerificarAuthController::class, "showLogin"])->name("admin.login");
Route::post("/admin/login", [VerificarAuthController::class, "login"])->name("admin.login.subimit");
Route::post("/admin/logout", [VerificarAuthController::class, "logout"])->name("admin.logout");