<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::any('/proxy/{path}', function (Request $request, $path) {
    $placeholder_url = "https://jsonplaceholder.typicode.com/";

    $query = $request->query();
    ksort($query);

    if(!$query){
        $full_route = $path;
    }else{
        $full_route = $path . '?' . http_build_query($query);
    }

    $forwarded_headers = collect($request->headers->all())->except([
        'host',
        'connection',
        'content-length',
        'expect',
        'upgrade',
        'via',
        'x-forwarded-for',
        'x-forwarded-host',
        'x-forwarded-proto',
        'te',
        'transfer-encoding',
    ])->toArray();

    ksort($forwarded_headers);

    foreach ($forwarded_headers as &$header) {
        sort($header);
    }

    unset($header);

    $full_url = $placeholder_url . $full_route;

    $cache_key = md5($full_url . "|" . json_encode($forwarded_headers));

    if ($request->isMethod('GET')){
        $response = Cache::remember($cache_key, 2000, function () use ($full_url, $forwarded_headers) {
            return Http::withHeaders($forwarded_headers)->get($full_url)->json();
        });

        return response()->json($response);
    }else{
        $response = Http::withHeaders($forwarded_headers)
            ->withBody($request->getContent())
            ->send($request->getMethod(), $full_url)
            ->json();

        return response()->json($response);
    }
});
