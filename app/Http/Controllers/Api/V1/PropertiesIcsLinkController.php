<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropertiesIcsLinkRequest;
use App\Http\Resources\PropertiesIcsLinkResource;
use App\Models\PropertiesIcsLink;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PropertiesIcsLinkController extends Controller
{
    /**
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
     * @return JsonResponse
     */
    public function store(PropertiesIcsLinkRequest $request)
    {
        $ics = PropertiesIcsLink::create($request->all());

        return (new PropertiesIcsLinkResource($ics))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    /**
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
     * @return JsonResponse
     */
    public function update(PropertiesIcsLinkRequest $request, PropertiesIcsLink $propertiesIcsLink)
    {
        $propertiesIcsLink->update($request->all());

        return (new PropertiesIcsLinkResource($propertiesIcsLink))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param PropertiesIcsLink $propertiesIcsLink
     * @return \Illuminate\Http\Response
     */
    public function destroy(PropertiesIcsLink $propertiesIcsLink)
    {
        $propertiesIcsLink->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
