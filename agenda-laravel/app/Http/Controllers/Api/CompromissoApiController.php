<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CompromissoRequest;
use App\Models\Compromisso;
use Illuminate\Http\JsonResponse;

/**
 * API REST — mantém compatibilidade total com as rotas do agenda.php original.
 *
 * GET    /api/compromissos          → index()
 * GET    /api/compromissos/{id}     → show()
 * POST   /api/compromissos          → store()
 * PUT    /api/compromissos/{id}     → update()
 * DELETE /api/compromissos/{id}     → destroy()
 */
class CompromissoApiController extends Controller
{
    /** Lista todos os compromissos */
    public function index(): JsonResponse
    {
        $compromissos = Compromisso::orderBy('data')->orderBy('horario')->get();

        return response()->json($compromissos);
    }

    /** Retorna um compromisso pelo ID */
    public function show(Compromisso $compromisso): JsonResponse
    {
        return response()->json($compromisso);
    }

    /** Cria um novo compromisso */
    public function store(CompromissoRequest $request): JsonResponse
    {
        $compromisso = Compromisso::create($request->validated());

        return response()->json($compromisso, 201);
    }

    /** Atualiza um compromisso existente */
    public function update(CompromissoRequest $request, Compromisso $compromisso): JsonResponse
    {
        $compromisso->update($request->validated());

        return response()->json($compromisso);
    }

    /** Remove um compromisso */
    public function destroy(Compromisso $compromisso): JsonResponse
    {
        $compromisso->delete();

        return response()->json(['mensagem' => 'Compromisso removido com sucesso.']);
    }
}
