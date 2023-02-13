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
     * @OA\Put(
     *     path="/v1/properties/{property}",
     *     operationId="propertyUpdate",
     *     tags={"Property"},
     *     summary="Update the specified property in storage.",
     *     @OA\Parameter(
     *         description="Property ID required to update data in database.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Update property info."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="Property to update not found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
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
     * @OA\Get(
     *     path="/v1/properties/{property}",
     *     operationId="propertyShow",
     *     tags={"Property"},
     *     summary="Shows info of the specified property.",
     *     @OA\Parameter(
     *         description="Property ID required to retrieve the data.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show property info."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="The property wasn't found."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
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
     * @OA\Get(
     *     path="/v1/contracts/list/{property}",
     *     operationId="propertyContractList",
     *     tags={"Property"},
     *     summary="Lists the property contracts.",
     *     @OA\Parameter(
     *         description="Property ID required to list the contracts.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show contract list of a property."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No contract list found for this property."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
     * Display the specified resource.
     *
     * @param Property $property
     * @return PropertyResource
     */
    public function contractList(Property $property)
    {
        $res = $property->load('contracts')->jsonSerialize();
        $arrContracts = [];
        if (isset($res['contracts']) && $res['contracts'] > 0) {
            foreach ($res['contracts'] as $contract) {
                // Only Current year and next. Add previous if exists too
                if (in_array($contract['year'], [date("Y") - 1,date("Y"), date("Y") + 1])) {
                    $arrContracts[$contract['year']] = $contract;
                }
            }
            $res['contracts'] = $arrContracts;
        }
        return new PropertyResource($res);
    }

    /**
     * @OA\Get(
     *     path="/v1/contracts/history/{property}",
     *     operationId="propertyContractHistory",
     *     tags={"Property"},
     *     summary="Gets the property contracts history.",
     *     @OA\Parameter(
     *         description="Property ID required to list the contract history.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show contract history of a property."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No contract history found for this property."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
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
     * @OA\Get(
     *     path="/v1/owners/list/{property}",
     *     operationId="propertyOwnersList",
     *     tags={"Property"},
     *     summary="Lists the properties owners.",
     *     @OA\Parameter(
     *         description="Property ID required to list the property owners.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show property owners."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No property owners found for this property."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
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
     * @OA\Get(
     *     path="/v1/ics-links/list/{property}",
     *     operationId="icsLinksList",
     *     tags={"Property"},
     *     summary="Lists the ics links.",
     *     @OA\Parameter(
     *         description="Property ID required to list the property ics links.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show property ics links."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No property ics links found for this property."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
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
     * @OA\Get(
     *     path="/v1/ibans/list/{property}",
     *     operationId="ibansList",
     *     tags={"Property"},
     *     summary="Lists the property ibans.",
     *     @OA\Parameter(
     *         description="Property ID required to list the property ibans.",
     *         in="path",
     *         name="property",
     *         required=true,
     *         @OA\Schema(type="integer"),
     *         @OA\Examples(example="int", value="349", summary="Insert property ID number.")
     *     ),
     *     @OA\Response(
     *         response=200,
     *         description="Show property ibans."
     *     ),
     *     @OA\Response(
     *         response=404,
     *         description="No property ibans found for this property."
     *     ),
     *     @OA\Response(
     *         response="default",
     *         description="There was an error."
     *     )
     * )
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
