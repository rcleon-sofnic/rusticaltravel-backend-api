<?php

namespace App\Http\Resources;

use App\Models\Contract;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Database\Eloquent\Collection;

class ContractResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if ($this->resource instanceof Collection) {
            return $this->resource;
        }
        $contractData = parent::toArray($request);
        $contractData = Contract::calculateNewStateStatus($contractData);
        $contractData['property']['price'] = PropertyResource::getPriceParsedData($contractData['property']);
        $contractData['property']['nightrestriction'] = PropertyResource::getNightRestrictionsParsedData($contractData['property']);
        $contractData['short_booking_conditions'] = $this->getShortBookingConditions($contractData);
        $contractData = json_decode(json_encode($contractData));
        return $contractData;
    }

    /**
     * Need to be called after getPriceParsedData and getNightRestrictionsParsedData
     * Only LOW night restrictions ranges matched prices
     *
     * @param $contractData
     * @return array
     */
    public static function getShortBookingConditions($contractData): array
    {
        $propertyData = $contractData['property'];
        // 1. First prepare data nightRestrictions ranges (only LOW)
        $nightrestrictionLowDates = [];
        if (count($propertyData['nightrestriction'])) {
            foreach ($propertyData['nightrestriction'] as $year => $nightrestrictionYearData) {
                foreach( $nightrestrictionYearData as $nrData) {
                    if ($nrData['mode'] == 'LOW') {
                        $nightrestrictionLowDates[$year][] = $nrData;
                    }
                }
            }
        }

        $shortBookingConditionsArray = [];
        if (isset($contractData['short_booking_conditions'])) {
            $shortBookingConditionsArray = $contractData['short_booking_conditions'];
        }

        // 3. Prepare JSON response
        $shortBookingConditions = [];
        if (count($propertyData['price'])) {
            foreach ($propertyData['price'] as $year => $yearPriceData) {
                foreach ($yearPriceData['prices_for_people'] as $person => $personPricedata) {
                    $index = 0;
                    foreach ($personPricedata as $range) {
                        if (isset($nightrestrictionLowDates[$year]) &&
                            self::inRange($range, $nightrestrictionLowDates[$year])
                        ) {
                            // Stored data
                            $type = $shortBookingConditionsArray[$year][$person][$index]['type'] ?? '';
                            $priceManual = $shortBookingConditionsArray[$year][$person][$index]['price_manual'] ?? 0;
                            $pricePenaltyEnable =
                                $shortBookingConditionsArray[$year][$person][$index]['price_penalty_enable'] ?? 0;
                            $currentShortBookingConditions['dates'] =
                                date("d-m-Y", strtotime($range['fecha_ini'])) . ' - ' .
                                date("d-m-Y", strtotime($range['fecha_fin']));
                            $currentShortBookingConditions['type'] = $type; // Prorrata / Manual / (empty)
                            $currentShortBookingConditions['price_manual'] = $priceManual;
                            $currentShortBookingConditions['price_penalty'] =
                                ceil($range['sell_price'] / 7);
                            $currentShortBookingConditions['price_penalty_enable'] = $pricePenaltyEnable;

                            $shortBookingConditions[$year][$person][] = $currentShortBookingConditions;
                            $index++;
                        }
                    }
                }
            }
        }

        return $shortBookingConditions;
    }

    /**
     * @param $personPricedata
     * @param $nightrestrictionLowDates
     * @return bool
     */
    public static function inRange($personPricedata, $nightrestrictionLowDates) {
        foreach ($nightrestrictionLowDates as $nrRange) {
            if ( $personPricedata['fecha_ini'] >= date("Y-m-d", strtotime($nrRange['fecha_ini'])) &&
                $personPricedata['fecha_fin'] <= date("Y-m-d", strtotime($nrRange['fecha_fin']))
            ) {
                return true;
            }
        }
        return false;
    }
}
