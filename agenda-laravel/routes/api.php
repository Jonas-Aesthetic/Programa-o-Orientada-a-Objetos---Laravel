<?php

use App\Http\Controllers\Api\CompromissoApiController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes  — /api/compromissos
|--------------------------------------------------------------------------
| Espelha exatamente as rotas do agenda.php original:
|
|  GET    /api/compromissos          → lista todos
|  GET    /api/compromissos/{id}     → busca por ID
|  POST   /api/compromissos          → cria novo
|  PUT    /api/compromissos/{id}     → atualiza
|  DELETE /api/compromissos/{id}     → remove
*/

Route::apiResource('compromissos', CompromissoApiController::class);
