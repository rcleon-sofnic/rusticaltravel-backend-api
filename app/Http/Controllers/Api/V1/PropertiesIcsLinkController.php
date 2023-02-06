<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertiesIcsLinkRequest;
use App\Http\Resources\PropertiesIcsLinkResource;
use App\Models\PropertiesIcsLink;
use Illuminate\Http\JsonResponse;

class PropertiesIcsLinkController extends Controller
{
    /**
     * @OA\Get(
     *     path="/v1/ics-links",
     *     operationId="propertiesIcsLinkAll",
     *     tags={"Properties Ics Link"},
     *     summary="Display a listing of the properties ics.",
     *     @OA\Response(
     *         response=200,
     *         description="Show all properties ics links."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No properties ics links list found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display a listing of the resource.
     *
     * @return PropertiesIcsLinkResource
     */
    public function index()
    {
        return new PropertiesIcsLinkResource(PropertiesIcsLink::with(['property'])->get());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  PropertiesIcsLinkRequest  $request
     * @return PropertiesIcsLinkResource
     */
    public function store(PropertiesIcsLinkRequest $request)
    {
        $ics = PropertiesIcsLink::create($request->all());

        return (new PropertiesIcsLinkResource($ics));
    }

    /**
     * @OA\Get(
     *     path="/v1/ics-links/{propertiesIcsLink}",
     *     operationId="propertiesIcsLinkShow",
     *     tags={"Properties Ics Link"},
     *     summary="Display the specified ics link iban.",
     *     @OA\Parameter(
     *         description="Property ID required to show the ics-link's iban.",
     *         in="path",
     *         name="propertiesIcsLink",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="14", summary="Insert ics link ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show ics link iban."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No ics link iban found for this property."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display the specified resource.
     *
     * @param PropertiesIcsLink $propertiesIcsLink
     * @return PropertiesIcsLinkResource
     */
    public function show(PropertiesIcsLink $propertiesIcsLink)
    {
        return new PropertiesIcsLinkResource($propertiesIcsLink->load('property'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  PropertiesIcsLinkRequest  $request
     * @param PropertiesIcsLink $propertiesIcsLink
     * @return PropertiesIcsLinkResource
     */
    public function update(PropertiesIcsLinkRequest $request, PropertiesIcsLink $propertiesIcsLink)
    {
        $propertiesIcsLink->update($request->all());

        return (new PropertiesIcsLinkResource($propertiesIcsLink));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param PropertiesIcsLink $propertiesIcsLink
     * @return JsonResponse
     */
    public function destroy(PropertiesIcsLink $propertiesIcsLink)
    {
        $propertiesIcsLink->delete();

        return response()->json(['message' => 'Deleted content'], 200);
    }
}
