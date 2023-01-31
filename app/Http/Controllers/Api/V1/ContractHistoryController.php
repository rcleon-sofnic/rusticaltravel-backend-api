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
     *     path="/contract-history",
     *     operationId="contractsHistory",
     *     tags={"Contract history"},
     *     summary="Display a listing of the resource.",
     *     @OA\Response(
     *         response="200",
     *         description="Everything is fine",
     *
     *     ),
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
