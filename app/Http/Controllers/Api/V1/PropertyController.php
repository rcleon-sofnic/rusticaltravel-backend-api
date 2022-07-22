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
use App\Models\Property;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;

class PropertyController extends Controller
{
    /**
     * Update the specified resource in storage.
     *
     * @param PropertyRequest $request
     * @param Property $property
     * @return PropertyResource
     */
    public function update(PropertyRequest $request, Property $property)
    {
        $property->update($request->all());

        return (new PropertyResource($property->load(Property::relations)));
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function show(Property $property)
    {
        $res = $property->load(Property::relations)->jsonSerialize();

        // We need to parse price and nightrestriction records. TODO => interfaces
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
                $nightRestrictions[$year] = $nightRestrictionParsed;
            }
            $res['nightrestriction'] = $nightRestrictions;
        }
        return $res;
    }

    /**
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function contractList(Property $property)
    {
        //return new PropertyResource($property->load('activeContracts'));  // Activar cuando se defina la condicion de "ACTIVO"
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
