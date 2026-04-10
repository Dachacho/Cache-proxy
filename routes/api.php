<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::any('/proxy/{path}', function (Request $request, $path) {
    $placeholder_url = "https://jsonplaceholder.typicode.com/";

    if(!$request->getQueryString()){
        $full_route = $path;
    }else{
        $full_route = $path . '?' . $request->getQueryString();
    }

    $full_url = $placeholder_url . $full_route;

    if ($request->isMethod('GET')){
        $response = Cache::remember($full_url, 2000, function () use ($full_url) {
            return Http::get($full_url)->json();
        });

        return response()->json($response);
    }else{
        return $request->getMethod();
    }
});
