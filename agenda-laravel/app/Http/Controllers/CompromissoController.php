<?php

namespace App\Http\Controllers;

use App\Http\Requests\CompromissoRequest;
use App\Models\Compromisso;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Controller Web — renderiza as views Blade.
 * Toda a lógica de CRUD que antes ficava em agenda.php
 * agora está distribuída nos métodos abaixo.
 */
class CompromissoController extends Controller
{
    /**
     * GET /compromissos
     * Lista todos os compromissos (equivalente ao listar() sem ID).
     */
    public function index(): View
    {
        $compromissos = Compromisso::orderBy('data')->orderBy('horario')->get();
        $totais = [
            'total'    => $compromissos->count(),
            'trabalho' => $compromissos->where('categoria', 'trabalho')->count(),
            'saude'    => $compromissos->where('categoria', 'saude')->count(),
            'pessoal'  => $compromissos->where('categoria', 'pessoal')->count(),
            'outro'    => $compromissos->where('categoria', 'outro')->count(),
        ];

        return view('compromissos.index', compact('compromissos', 'totais'));
    }

    /**
     * GET /compromissos/create
     * Exibe o formulário de criação.
     */
    public function create(): View
    {
        return view('compromissos.create', [
            'categorias' => Compromisso::CATEGORIAS,
        ]);
    }

    /**
     * POST /compromissos
     * Persiste um novo compromisso (equivalente ao criar()).
     */
    public function store(CompromissoRequest $request): RedirectResponse
    {
        Compromisso::create($request->validated());

        return redirect()
            ->route('compromissos.index')
            ->with('success', 'Compromisso criado com sucesso! 🎉');
    }

    /**
     * GET /compromissos/{id}
     * Exibe os detalhes de um compromisso (equivalente ao listar($id)).
     */
    public function show(Compromisso $compromisso): View
    {
        return view('compromissos.show', compact('compromisso'));
    }

    /**
     * GET /compromissos/{id}/edit
     * Exibe o formulário de edição.
     */
    public function edit(Compromisso $compromisso): View
    {
        return view('compromissos.edit', [
            'compromisso' => $compromisso,
            'categorias'  => Compromisso::CATEGORIAS,
        ]);
    }

    /**
     * PUT /compromissos/{id}
     * Atualiza um compromisso existente (equivalente ao atualizar()).
     */
    public function update(CompromissoRequest $request, Compromisso $compromisso): RedirectResponse
    {
        $compromisso->update($request->validated());

        return redirect()
            ->route('compromissos.index')
            ->with('success', 'Compromisso atualizado! ✅');
    }

    /**
     * DELETE /compromissos/{id}
     * Remove um compromisso (equivalente ao remover()).
     */
    public function destroy(Compromisso $compromisso): RedirectResponse
    {
        $nome = $compromisso->titulo;
        $compromisso->delete();

        return redirect()
            ->route('compromissos.index')
            ->with('error', "\"$nome\" foi removido.");
    }
}
