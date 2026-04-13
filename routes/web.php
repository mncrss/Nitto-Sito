<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\WhoController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\PrenoController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect('indice');
});

Route::get('login', 'App\Http\Controllers\LoginController@login_form');
Route::post('login', 'App\Http\Controllers\LoginController@do_login');
Route::get('register', 'App\Http\Controllers\LoginController@register_form');
Route::post('register', 'App\Http\Controllers\LoginController@do_register');
Route::get('logout', 'App\Http\Controllers\LoginController@logout');
Route::get('/check_email', 'App\Http\Controllers\LoginController@checkEmail');
Route::get('/check_username', 'App\Http\Controllers\LoginController@checkUsername');

Route::get('indice', 'App\Http\Controllers\HomeController@indice');
Route::get('homepage', 'App\Http\Controllers\HomeController@homepage');
Route::get('recensioni', 'App\Http\Controllers\HomeController@recensioni');
Route::post('/rece', 'App\Http\Controllers\HomeController@do_recensioni');

Route::get('chisiamo', 'App\Http\Controllers\WhoController@chisiamo');
Route::get('chisiamo/search/{id}', 'App\Http\Controllers\WhoController@search');

Route::get('menu', 'App\Http\Controllers\MenuController@menu');
Route::get('/piatti', 'App\Http\Controllers\MenuController@mostra_piatti');
Route::post('/favorites', 'App\Http\Controllers\MenuController@add_prefe');
Route::get('menu/vini/{nome}', 'App\Http\Controllers\MenuController@vini');

Route::get('prenota', 'App\Http\Controllers\PrenoController@prenota');
Route::post('/prenotazione', 'App\Http\Controllers\PrenoController@do_prenotazioni');

Route::get('profile', 'App\Http\Controllers\ProfileController@profile');
Route::get('/preferiti', 'App\Http\Controllers\ProfileController@mostra_prefe');
Route::get('/prenotazioni', 'App\Http\Controllers\ProfileController@mostra_preno');
Route::post('/rimuovi', 'App\Http\Controllers\ProfileController@rimuovi_prefe');