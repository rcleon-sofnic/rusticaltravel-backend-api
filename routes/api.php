<?php

/**
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

use App\Http\Controllers\Api\V1\AuthCookieNameController;
use App\Http\Controllers\Api\V1\ContractController;
use App\Http\Controllers\Api\V1\ContractHistoryController;
use App\Http\Controllers\Api\V1\IbanController;
use App\Http\Controllers\Api\V1\PhraseController;
use App\Http\Controllers\Api\V1\PropertiesIcsLinkController;
use App\Http\Controllers\Api\V1\PropertyController;
use App\Http\Controllers\Api\V1\TemplateController;
use App\Http\Middleware\TokenAuth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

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
    Route::middleware('tokenAuth')->group(function () {
        Route::get('contracts', [ContractController::class, 'index']);
        Route::get('contracts/{contract}', [ContractController::class, 'show']); //Devuelve la información de un contrato por su id
        Route::post('contracts', [ContractController::class, 'store']);
        Route::put('contracts/{contract}', [ContractController::class, 'update']); //Actualiza con la info pasada el contrato id , si un campo va vacío lo eliminará. Si no va, ni lo actualiza ni lo guarda (ver esto con front, quizá se puede enviar TODO el formulario en cada update, no sé como ira esto )
        Route::put('contracts/publish/{contract}/{publish}', [ContractController::class, 'publishUnpublish']);
        Route::delete('contracts/{contract}', [ContractController::class, 'destroy']);

        Route::get('contract-histories', [ContractHistoryController::class, 'index']);
        Route::get('contract-histories/{contractHistory}', [ContractHistoryController::class, 'show']);
        Route::post('contract-histories', [ContractHistoryController::class, 'store']);
        Route::put('contract-histories/{contractHistory}', [ContractHistoryController::class, 'update']);
        Route::delete('contract-histories/{contractHistory}', [ContractHistoryController::class, 'destroy']);

        Route::get('ics-links', [PropertiesIcsLinkController::class, 'index']);
        Route::get('ics-links/{propertiesIcsLink}', [PropertiesIcsLinkController::class, 'show']);

        Route::get('ibans', [IbanController::class, 'index']);
        Route::get('ibans/{iban}', [IbanController::class, 'show']);

        Route::get('contracts/pdf/{contract}/{type}', [ContractController::class, 'pdf']); //Devuelve el PDF (para descargar) del contrato id con la plantilla type pasada por parámetro (cada type devuelve un PDF distinto) type será una cadena
        Route::get('contracts/send/{contract}/{type}', [ContractController::class, 'send']); //Este endpoint prepara el envía por correo electrónico (al email del contract manager relacionado con la propiedad del contrato id). El type es el tipo de PDF del contrato que se mandará adjunto en el email
        Route::post('contracts/email/{contract}/{type}', [ContractController::class, 'email']); //Este endpoint envía por correo electrónico el email revisado
        Route::get('contract-histories/pdf/{contractHistory}', [ContractHistoryController::class, 'pdf']); //Devuelve el PDF (para descargar) del historico de contrato id con la plantilla type pasada por parámetro (cada type devuelve un PDF distinto) type será una cadena

        Route::get('owners/list/{property}', [PropertyController::class, 'ownerList']); //Devuelve listado de propietarios para la propiedad property_id
        Route::get('contracts/list/{property}', [PropertyController::class, 'contractList']); //Devuelve listado de contratos para la propiedad property_id
        Route::get('contracts/history/{property}', [PropertyController::class, 'contractHistory']); //Historial de contratos de la propiedad property_id
        Route::get('ics-links/list/{property}', [PropertyController::class, 'icsLinksList']); //Devuelve listado de ICS para la propiedad property_id
        Route::get('ibans/list/{property}', [PropertyController::class, 'ibanList']); //Devuelve listado de ibans para la propiedad property_id

        Route::get('properties/{property}', [PropertyController::class, 'show']); //Devuelve la propiedad con todos los datos relacionados
        Route::put('properties/{property}', [PropertyController::class, 'update']); //Actualiza la propiedad con los datos proporcionados

        Route::get('phrases', [PhraseController::class, 'index']); //Devuelve unas frases tipo agrupadas con temática (cada frase en N idiomas, los que haya dados de alta en Joomla, ahioa mismo y no creo que cambie EN y ES)
        Route::get('templates', [TemplateController::class, 'index']);
        Route::get('templates/{template}', [TemplateController::class, 'show']);
    });

    Route::get('auth-cookie-name', [AuthCookieNameController::class, 'get']);
});
Route::apiResource('auth-cookie-name', AuthCookieNameController::class);
Route::apiResource('contract', ContractController::class);
Route::apiResource('contract-history', ContractHistoryController::class);
Route::apiResource('phrase', PhraseController::class);
Route::apiResource('properties-ics-link', PropertiesIcsLinkController::class);
Route::apiResource('property', PropertyController::class);
Route::apiResource('template', TemplateController::class);
Route::apiResource('user-property', UserPropertyController::class);
Route::apiResource('iban', IbanController::class);
