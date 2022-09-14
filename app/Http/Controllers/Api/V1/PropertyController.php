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
        //return new PropertyResource($property->load($this->relations));
        $res = $property->load(Property::relations)->jsonSerialize();
        $return['data'] = Property::parsePropertyRawData($res);

        return $return;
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
