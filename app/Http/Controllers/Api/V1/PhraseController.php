<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PhraseRequest;
use App\Http\Resources\PhraseResource;
use App\Models\Phrase;

class PhraseController extends Controller
{
    /**
     * @OA\Get(
     *     path="/phrase",
     *     operationId="phraseAll",
     *     tags={"Phrase"},
     *     summary="Display a listing of the resource.",
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *
     *     ),
     * )
     * Display a listing of the resource.
     *
     * @return PhraseResource
     */
    public function index()
    {
        return new PhraseResource(Phrase::all()->sortBy('ordering'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  PhraseRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(PhraseRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param Phrase $phrase
     * @return \Illuminate\Http\Response
     */
    public function show(Phrase $phrase)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  PhraseRequest  $request
     * @param Phrase $phrase
     * @return \Illuminate\Http\Response
     */
    public function update(PhraseRequest $request, Phrase $phrase)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Phrase $phrase
     * @return \Illuminate\Http\Response
     */
    public function destroy(Phrase $phrase)
    {
        //
    }
}
