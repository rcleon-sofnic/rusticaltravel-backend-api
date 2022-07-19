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
use App\Http\Requests\PropertyRequest;
use App\Http\Resources\PropertyResource;
use App\Models\Iban;
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PropertyController extends Controller
{
    private $relations = ['contracts', 'icsLinks', 'owners', 'contractsHistory', 'iban', 'price'];
    /**
     * Update the specified resource in storage.
     *
     * @param PropertyRequest $request
     * @param Property $property
     * @return JsonResponse
     */
    public function update(PropertyRequest $request, Property $property)
    {
        $property->update($request->all());
        if ($request->has('iban')) {
            $iban = Iban::find($request['iban']['id']);
            $iban->update($request['iban']);
        }

        return (new PropertyResource($property->load($this->relations)))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function show(Property $property)
    {
        $res = $property->load($this->relations)->jsonSerialize();
        // We need to parse price records. TODO => interfaces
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
                    'cost_price' => $priceInfo['cost_price'],
                    'margin' => $priceInfo['margin'],
                    'sell_price' => $priceInfo['sell_price'],
                    'tipo' => $priceInfo['tipo']
                ];
                $prices[$year][$personasHasta][] = $priceInfoParsed;
            }
            $res['price'] = $prices;
        }

        return $res;
        //return new PropertyResource($property->load($this->relations));
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function contractList(Property $property)
    {
        return new PropertyResource($property->load('contracts'));
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function contractHistory(Property $property)
    {
        return new PropertyResource($property->load('contractsHistory'));
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function ownerList(Property $property)
    {
        return new PropertyResource($property->load('owners'));
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function icsLinksList(Property $property)
    {
        return new PropertyResource($property->load('icsLinks'));
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function ibanList(Property $property)
    {
        return new PropertyResource($property->load('iban'));
    }
}
