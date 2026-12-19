<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');

});

   Route::get('/hello', function ()
    {
    return view('hello', [
        'nama' => 'Agus Sugianto',
        'goal' => 'Membangun aplikasi web lebih rapih dan terstruktur dengan arsitektur MVC'
    ]);
});
