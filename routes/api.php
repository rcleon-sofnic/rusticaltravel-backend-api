<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\ContractController;
use App\Http\Controllers\Api\V1\AuthCookieNameController;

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

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {
    //Route::middleware('auth:sanctum')->group(function() {
        Route::get('contract', [ContractController::class, 'index']);
        Route::post('contract', [ContractController::class, 'store']);
        Route::put('contract/{contract}', [ContractController::class, 'update']); //Actualiza con la info pasada el contrato id , si un campo va vacío lo eliminará. Si no va, ni lo actualiza ni lo guarda (ver esto con front, quizá se puede enviar TODO el formulario en cada update, no sé como ira esto )
        Route::delete('contract/{contract}', [ContractController::class, 'destroy']);
        Route::get('contract/{contract}', [ContractController::class, 'show']); //Devuelve la información de un contrato por su id
        Route::get('contract/pdf/{contract}/{type}', [ContractController::class, 'pdf']); //Devuelve el PDF (para descargar) del contrato id con la plantilla type pasada por parámetro (cada type devuelve un PDF distinto)
        Route::get('contract/send/{contract}/{type}', [ContractController::class, 'send']); //El method no lo tengo claro, pero porque no sé cual se suele usar. Este endpoint envía por correo electrónico (al email del contract manager relacionado con la propiedad del contrato id). El type es el tipo de PDF del contrato que se mandará adjunto en el email
        //Route::get('contract/list/{property}', [PropertyController::class, 'contractList']); //Devuelve listado de contratos para la propiedad property_id
        //Route::get('contract/history/{property_id}', [PropertyController::class, 'contractHistory']); //Historial de contratos de la propiedad property_id
        //Route::get('phrases', [PhrasesController::class, 'index']); //Devuelve unas frases tipo agrupadas con temática (cada frase en N idiomas, los que haya dados de alta en Joomla, ahioa mismo y no creo que cambie EN y ES)
        Route::get('auth-cookie-name', [AuthCookieNameController::class, 'get']);
    //});
});
