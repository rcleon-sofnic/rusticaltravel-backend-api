<?php
/**
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContractRequest;
use App\Http\Resources\ContractResource;
use App\Models\Contract;
use App\Models\Iban;
use App\Models\PropertiesIcsLink;
use App\Models\Property;
use Illuminate\Http\JsonResponse;

class ContractController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return ContractResource
     */
    public function index()
    {
        //abort_if(Gate::denies('contract_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractResource(Contract::with(['property'])->get());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ContractRequest $request
     * @return ContractResource
     */
    public function store(ContractRequest $request)
    {
        $contractData = $request->all();
        $contractData['state'] = Contract::STATE_NEW;
        $contractData['status'] = Contract::STATUS_PENDING;
        $contractData = Contract::calculateNewStateStatus($contractData);
        $request->merge($contractData);

        $contract = Contract::create($request->all());

        return (new ContractResource($contract));
    }

    /**
     * Display the specified resource.
     *
     * @param Contract $contract
     * @return array
     */
    public function show(Contract $contract)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // We need to parse price and nightrestriction records. TODO => interfaces
        $res = $contract->load('property')->jsonSerialize();
        $res = Contract::calculateNewStateStatus($res);
        if (isset($res['property'])) {
            $res['property'] = Property::parsePropertyRawData($res['property']);
        }

        $res['short_booking_conditions'] = Contract::getShortBookingConditions($res);

        $return['data'] = $res;
        return $return;

        //return new ContractResource($contract->load('property'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ContractRequest $request
     * @param Contract $contract
     * @return ContractResource
     */
    public function update(ContractRequest $request, Contract $contract)
    {
        $contractData = $request->all();
        $contractData = Contract::prepareAndValidateEnteredData($contractData, $contract);
        $request->merge($contractData);

        $contract->update($request->all());

        if ($request->has('property')) {
            $prop = Property::find($request['property']['id']);
            $prop->update($request['property']);

            if (isset($request['property']['iban'])) {
                $iban = Iban::find($request['property']['iban']['id']);
                $iban->update($request['property']['iban']);
            }
            if (isset($request['property']['ics_links'])) {
                foreach ($request['property']['ics_links'] as $ics_link){
                    $ics = PropertiesIcsLink::find($ics_link['id']);
                    $ics->update($ics_link);
                }
            }
        }
        return (new ContractResource($contract->load('property')));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Contract $contract
     * @return JsonResponse
     */
    public function destroy(Contract $contract)
    {
        //abort_if(Gate::denies('contract_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $contract->delete();
        return response()->json(['message' => 'Deleted content'], 200);
    }

}
