<?php

use App\Http\Controllers\CompromissoController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('compromissos.index');
});

Route::resource('compromissos', CompromissoController::class);
