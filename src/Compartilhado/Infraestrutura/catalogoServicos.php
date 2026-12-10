<?php 

use App\Compartilhado\Infraestrutura\Rotas;

Rotas::get('/', 'HomeController@index');
Rotas::get('/saude', 'SaudeController@index');
//Route::post('/', '');
//Route::put('/', '');
//Route::delete('/', '');