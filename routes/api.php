<?php

use App\Http\Controllers\BackendController;
use App\Http\Controllers\AlbisteaController;
use App\Http\Controllers\QueriesController;
use Illuminate\Support\Facades\Route;

Route::get("/test", function(){                  // el /test que esta metido en el codigo es la ruta que hace falta para buscarlo
    return "El backend funciona perfectamente";
});

Route::get("/backend", [BackendController::class, "getAll"]);
Route::get("/backend/{id?}", [BackendController::class, "get"]);

Route::post("/backend", [BackendController::class, "create"]);

Route::put("/backend/{id}", [BackendController::class, "update"]);

Route::delete("/backend/{id}", [BackendController::class, "delete"]);



Route::get("/query", [QueriesController::class, "get"]);
Route::get("/query/{id}", [QueriesController::class, "getById"]);
Route::get("/query/method/names", [QueriesController::class, "getNames"]);
Route::get("/query/method/search/{name}/{price}", [QueriesController::class, "searchName"]);
Route::get("/query/method/searchString/{value}", [QueriesController::class, "searchString"]);
Route::get("/query/method/searchStringOr/{value}", [QueriesController::class, "searchStringOr"]);
Route::post("/query/method/advancedSearch", [QueriesController::class, "advancedSearch"]);
Route::get("/query/method/join", [QueriesController::class, "join"]);
Route::get("/query/method/groupby", [QueriesController::class, "groupBy"]);


route::apiResource("/albistea", AlbisteaController::class);
