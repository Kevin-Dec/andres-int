<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiMapasController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/
// Ruta Pública (El control de acceso lo hará el archivo de configuración CORS)
Route::get('/v1/ptars-geojson', [ApiMapasController::class, 'getPtarsGeoJson']);

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
