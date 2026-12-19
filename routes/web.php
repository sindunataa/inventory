<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function() {
    return view('hello', [
        'nama' => 'Sindunata', 
        'goal' => 'membuat aplikasi inventory go live'
    ]);
});
