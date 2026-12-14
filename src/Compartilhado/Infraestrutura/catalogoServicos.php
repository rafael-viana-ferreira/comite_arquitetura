<?php 

use App\Compartilhado\Infraestrutura\Rotas;

Rotas::get('/', 'HomeController@index');
Rotas::get('/saude', 'SaudeController@index');
Rotas::get('/eventos', 'EventoController@index');
Rotas::get('/eventos/{id}', 'EventoController@mostrar');
//Route::post('/', '');
//Route::put('/', '');
//Route::delete('/', '');