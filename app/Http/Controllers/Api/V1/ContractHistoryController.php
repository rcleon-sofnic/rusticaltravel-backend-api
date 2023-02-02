<?php

/**
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Http\Controllers\Api\V1;

use App\Classes\GcPDF;
use App\Http\Controllers\Controller;
use App\Http\Requests\ContractHistoryRequest;
use App\Http\Resources\ContractHistoryResource;
use App\Models\ContractHistory;
use Illuminate\Http\JsonResponse;

class ContractHistoryController extends Controller
{
    /**
     * @OA\Get(
     *     path="/v1/contract-histories",
     *     operationId="contractsHistoriesAll",
     *     tags={"Contract histories"},
     *     summary="Display a listing of contract histories.",
     *     @OA\Response(
     *         response=200,
     *         description="Show requested listing of contract histories."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No listing of contract histories found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display a listing of the resource.
     *
     * @return ContractHistoryResource
     */
    public function index()
    {
        //abort_if(Gate::denies('contract_history_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractHistoryResource(ContractHistory::with(['contract'])->get());
    }

    /**
     * @OA\Post(
     *     path="/v1/contract-histories",
     *     operationId="contractsHistoriesCreate",
     *     tags={"Contract histories"},
     *     summary="Store a newly created contract history.",     *
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *
     *     ),
     * )
     * Store a newly created resource in storage.
     *
     * @param ContractHistoryRequest  $request
     * @return ContractHistoryResource
     */
    public function store(ContractHistoryRequest $request)
    {
        $contractHistory = ContractHistory::create($request->all());

        return (new ContractHistoryResource($contractHistory));
    }

    /**
     * @OA\Get(
     *     path="/v1/contract-histories/{contractHistory}",
     *     operationId="contractsHistoriesShow",
     *     tags={"Contract histories"},
     *     summary="Display the specified contract history.",
     *     @OA\Parameter(
     *         description="Contract history ID required to show Contract history's data.",
     *         in="path",
     *         name="contractHistory",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="7", summary="Insert Contract history ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Shows requested Contract history data."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No Contract history data found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display the specified resource.
     *
     * @param ContractHistory $contractHistory
     * @return ContractHistoryResource
     */
    public function show(ContractHistory $contractHistory)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractHistoryResource($contractHistory->load('property'));
    }

    /**
     * @OA\Put(
     *     path="/v1/contract-histories/{contractHistory}",
     *     operationId="contractsHistoriesUpdate",
     *     tags={"Contract histories"},
     *     summary="Updates the specified contract history.",
     *     @OA\Parameter(
     *         description="Contract history ID required to update Contract history's data.",
     *         in="path",
     *         name="contractHistory",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="7", summary="Insert Contract history ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Updates requested Contract history data."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No Contract history data found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Update the specified resource in storage.
     *
     * @param ContractHistoryRequest  $request
     * @param ContractHistory $contractHistory
     * @return ContractHistoryResource
     */
    public function update(ContractHistoryRequest $request, ContractHistory $contractHistory)
    {
        $contractHistory->update($request->all());

        return (new ContractHistoryResource($contractHistory));
    }

    /**
     * @OA\Delete(
     *     path="/v1/contract-histories/{contractHistory}",
     *     operationId="contractsHistoriesDelete",
     *     tags={"Contract histories"},
     *     summary="Deletes the specified contract history.",
     *     @OA\Parameter(
     *         description="Contract history ID required to delete Contract history's data.",
     *         in="path",
     *         name="contractHistory",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="95", summary="Insert Contract history ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Deletes requested Contract history data."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No Contract history data found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * )
     * Remove the specified resource from storage.
     *
     * @param ContractHistory $contractHistory
     * @return JsonResponse
     */
    public function destroy(ContractHistory $contractHistory)
    {
        //abort_if(Gate::denies('contract_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $contractHistory->delete();

        return response()->json(['message' => 'Deleted content'], 200);
    }

    /**
     * @OA\Get(
     *     path="/v1/contract-histories/pdf/{contractHistory}",
     *     operationId="contractsHistoriesGetPDF",
     *     tags={"Contract histories"},
     *     summary="Gets the specified contract history PDF.",
     *     *     @OA\Parameter(
     *         description="Contract history ID required to show contract history PDF.",
     *         in="path",
     *         name="contractHistory",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="7", summary="Contract history ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show requested contract history PDF."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No contract history PDF found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * )
     * Create history contract PDF.
     *
     * @param ContractHistory $contractHistory
     * @return JsonResponse
     */
    public function pdf(ContractHistory $contractHistory)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return (new GcPDF)->pdfFromContent($contractHistory->content, $contractHistory->type, true);
    }
}
