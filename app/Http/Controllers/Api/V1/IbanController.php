<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\IbanRequest;
use App\Http\Resources\IbanResource;
use App\Models\Iban;

class IbanController extends Controller
{
    /**
     * @OA\Get(
     *     path="/v1/ibans",
     *     operationId="ibanAll",
     *     tags={"Ibans"},
     *     summary="Display a listing of ibans.",
     *     @OA\Response(
     *         response=200,
     *         description="Show all the ibans."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No ibans found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display a listing of the resource.
     *
     * @return IbanResource
     */
    public function index()
    {
        return new IbanResource(Iban::all());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  IbanRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(IbanRequest $request)
    {
        //
    }

    /**
     * @OA\Get(
     *     path="/v1/ibans/{iban}",
     *     operationId="ibanShow",
     *     tags={"Ibans"},
     *     summary="Display the specified iban.",
     *     @OA\Parameter(
     *         description="Iban ID required to show iban's data.",
     *         in="path",
     *         name="iban",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="205", summary="Insert iban ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show requested iban data."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No iban data found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display the specified resource.
     *
     * @param Iban $iban
     * @return IbanResource
     */
    public function show(Iban $iban)
    {
        return new IbanResource($iban);
        //return new IbanResource($iban->load('property'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param Iban $iban
     * @return \Illuminate\Http\Response
     */
    public function edit(Iban $iban)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  IbanRequest  $request
     * @param Iban $iban
     * @return \Illuminate\Http\Response
     */
    public function update(IbanRequest $request, Iban $iban)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Iban $iban
     * @return \Illuminate\Http\Response
     */
    public function destroy(Iban $iban)
    {
        //
    }
}
