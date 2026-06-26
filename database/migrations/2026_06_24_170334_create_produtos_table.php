<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produtos', function (Blueprint $table) {
            $table->id();
            $table->foreignId("fornecedor_id")
                ->constrained("fornecedors")->onDelete("cascade");

            $table->string("nome", 255);
            $table->string("nome_en", 255);
            $table->text("descricao")->nullable();
            $table->text("descricao_en")->nullable();
            $table->string("sku", 8)->index()->unique();
            $table->string("marca");
            $table->integer("peso_bruto");
            $table->integer("peso_liquido");
            $table->string("unidade_peso")->default("kg");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produtos');
    }
};
