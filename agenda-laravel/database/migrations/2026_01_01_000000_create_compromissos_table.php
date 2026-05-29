<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Cria a tabela `compromissos`.
 * Substitui o arquivo compromissos.json original — os dados agora ficam
 * em um banco de dados relacional (SQLite por padrão, mas compatível com
 * MySQL, PostgreSQL, etc.).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('compromissos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 120);
            $table->text('descricao')->nullable();
            $table->date('data');
            $table->time('horario');
            $table->enum('categoria', ['trabalho', 'saude', 'pessoal', 'outro'])
                  ->default('outro');
            $table->timestamps(); // created_at e updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('compromissos');
    }
};
