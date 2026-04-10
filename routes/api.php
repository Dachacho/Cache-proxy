<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::any('/proxy/{path}', function (Request $request, $path) {
    $placeholder_url = "https://jsonplaceholder.typicode.com/";

    if ($request->isMethod('GET')){
        $response = Cache::remember($request->fullUrl(), 2000, function () use ($placeholder_url, $path) {
            return Http::get($placeholder_url . $path)->body();
        });

        return response()->json($response, 200);
    }else{
        return $request->getMethod();
    }
});
