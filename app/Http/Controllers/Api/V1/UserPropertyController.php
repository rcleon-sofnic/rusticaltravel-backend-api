<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\UserProperty;

class UserPropertyController extends Controller
{
    /**
     * @OA\Get(
     *     path="/user-property",
     *     operationId="userPropertyAll",
     *     tags={"User property"},
     *     summary="Display a listing of the user property.",
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *
     *     ),
     * )
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\UserProperty  $userProperty
     * @return \Illuminate\Http\Response
     */
    public function show(UserProperty $userProperty)
    {
        //
    }
}
