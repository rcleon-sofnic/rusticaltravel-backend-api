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
use Illuminate\Http\Response;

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
     * @return JsonResponse
     */
    public function store(ContractRequest $request)
    {
        $contract = Contract::create($request->all());

        return (new ContractResource($contract))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    protected function parsePropertyRawData($data)
    {
        $res = $data['property'];
        $prices = [];
        if (isset($res['price'])){
            foreach ($res['price'] as $priceInfo){
                $year = $priceInfo['year'];
                if (!isset($prices[$year])) {
                    $prices[$year]['descripcion'] = $priceInfo['descripcion'];
                    $prices[$year]['descripcion_lnges'] = $priceInfo['descripcion_lnges'];
                }
                $personasHasta = $priceInfo['personas_hasta'];
                $priceInfoParsed = [
                    'fecha_ini' => $priceInfo['fecha_ini'],
                    'fecha_fin' => $priceInfo['fecha_fin'],
                    'texto_personas' => $priceInfo['texto_personas'],
                    'texto_personas_lnges' => $priceInfo['texto_personas_lnges'],
                    'cost_price' => $priceInfo['cost_price'],
                    'margin' => $priceInfo['margin'],
                    'sell_price' => $priceInfo['sell_price'],
                    'tipo' => $priceInfo['tipo']
                ];
                $prices[$year]['prices_for_people'][$personasHasta][] = $priceInfoParsed;
            }
            $res['price'] = $prices;
        }

        // NightRestriction
        $nightRestrictions = [];
        if (isset($res['nightrestriction'])){
            $nightrestrictionNewModes = [
                'MAX' => '7 nigths or multiple (MAX)',
                'MID' => '7 nigths minimum (MID)',
                'LOW' => '4 nigths minimum (LOW)'
            ];

            foreach ($res['nightrestriction'] as $nightRestriction){
                $year = $nightRestriction['year'];
                $textoGaps = 'No gaps allowed';
                if ($nightRestriction['mode'] != 'MAX') {
                    $textoGaps = 'Gaps allowed';
                    if($nightRestriction['gaps'] > 0 && $nightRestriction['gaps'] <= 6) {
                        $textoGaps = $nightRestriction['gaps'].' day gap';
                    }
                }
                $nightRestrictionParsed = [
                    'night_restriction' => $nightrestrictionNewModes[$nightRestriction['mode']],
                    'range_of_dates' =>
                        date("l, d-m-Y", strtotime($nightRestriction['fecha_ini'])) . ' - ' .
                        date("l, d-m-Y", strtotime($nightRestriction['fecha_fin'])),
                    'gaps' => $textoGaps,
                    'special' => $nightRestriction['special'],
                ];
                $nightRestrictions[$year][] = $nightRestrictionParsed;
            }
            $res['nightrestriction'] = $nightRestrictions;
        }

        $data['property'] = $res;

        return $data;

    }

    /**
     * Display the specified resource.
     *
     * @param Contract $contract
     * @return ContractResource
     */
    public function show(Contract $contract)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // We need to parse price and nightrestriction records. TODO => interfaces
        $res = $contract->load('property')->jsonSerialize();
        $res = $this->parsePropertyRawData($res);
        $return['data'] = $res;
        return $return;

        //return new ContractResource($contract->load('property'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ContractRequest $request
     * @param Contract $contract
     * @return JsonResponse
     */
    public function update(ContractRequest $request, Contract $contract)
    {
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

        return (new ContractResource($contract->load('property')))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Contract $contract
     * @return Response
     */
    public function destroy(Contract $contract)
    {
        //abort_if(Gate::denies('contract_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $contract->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
