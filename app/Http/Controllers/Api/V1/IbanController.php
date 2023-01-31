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
     *     path="/iban",
     *     operationId="ibanAll",
     *     tags={"Iban"},
     *     summary="Display a listing of the resource.",
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *
     *     ),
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
