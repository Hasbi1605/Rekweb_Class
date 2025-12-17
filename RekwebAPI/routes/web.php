<?php

use App\Http\Controllers\ControllerBuku;
use Laravel\Lumen\Routing\Router;

/** @var \Laravel\Lumen\Routing\Router $router */

/*
|--------------------------------------------------------------------------
| Application Routes
|--------------------------------------------------------------------------
|
| Here is where you can register all of the routes for an application.
| It is a breeze. Simply tell Lumen the URIs it should respond to
| and give it the Closure to call when that URI is requested.
|
*/

$router->get('/', function () use ($router) {
    return $router->app->version();
});

$router->post('/buku', 'ControllerBuku@create');
$router->get('/buku', 'ControllerBuku@index');
$router->get('/detail/{id}', 'ControllerBuku@detail');
$router->put('/update/{id}', 'ControllerBuku@update');
$router->delete('/databarang/{id}', 'ControllerBuku@delete');
