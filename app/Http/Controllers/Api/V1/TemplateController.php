<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\TemplateRequest;
use App\Http\Resources\TemplateResource;
use App\Models\Template;

class TemplateController extends Controller
{
    /**
     * @OA\Get(
     *     path="/v1/templates",
     *     operationId="templateAll",
     *     tags={"Template"},
     *     summary="Display a listing of the templates.",
     *     @OA\Response(
     *         response=200,
     *         description="Show all templates info."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No template was found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display a listing of the resource.
     *
     * @return TemplateResource
     */
    public function index()
    {
        return new TemplateResource(Template::all());
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \App\Http\Requests\TemplateRequest  $request
     * @return \Illuminate\Http\Response
     */
    public function store(TemplateRequest $request)
    {
        //
    }

    /**
     * @OA\Get(
     *     path="/v1/templates/{templates}",
     *     operationId="templateShow",
     *     tags={"Template"},
     *     summary="Display the specified template.",
     *     @OA\Parameter(
     *         description="Template ID required to retrieve the data.",
     *         in="path",
     *         name="templates",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="3", summary="Insert template ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show info of requested template"
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The requested template wasn't found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display the specified resource.
     *
     * @param  \App\Models\Template  $template
     * @return TemplateResource
     */
    public function show(Template $template)
    {
        return new TemplateResource($template);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function edit(Template $template)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \App\Http\Requests\TemplateRequest  $request
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function update(TemplateRequest $request, Template $template)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Template  $template
     * @return \Illuminate\Http\Response
     */
    public function destroy(Template $template)
    {
        //
    }
}
