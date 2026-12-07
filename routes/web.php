<?php

use Illuminate\Support\Facades\Route;
use OpenApi\Generator;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/api/openapi.json', function () {
    $documento = (new Generator())->generate([
        app_path('Http/Controllers'),
    ]);

    return response($documento->toJson(), 200, [
        'Content-Type' => 'application/json',
    ]);
});

Route::view('/api/docs', 'api-docs');