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

    $identity_headers = collect($request->headers->all())->only([
        'authorization',
        'accept',
        'accept-language',
    ])->toArray();

    $full_url = $placeholder_url . $full_route;

    $cache_key = md5($full_url . "|" . json_encode($identity_headers));

    $from_cache = false;

    if ($request->isMethod('GET')){
        if(Cache::has($cache_key)){
            $from_cache = true;
            $response = Cache::get($cache_key);
        }else{
            $from_cache = false;
            $response = Http::withHeaders($forwarded_headers)->get($full_url)->json();

            Cache::put($cache_key, $response, now()->addMinutes(5));
        }

    }else{
        $response = Http::withHeaders($forwarded_headers)
            ->withBody($request->getContent())
            ->send($request->getMethod(), $full_url)
            ->json();

    }

    $header_cache_hit = $from_cache ? 'HIT' : 'MISS';

    return response()->json($response)->header('X-Cache-Hit', $header_cache_hit);
});
