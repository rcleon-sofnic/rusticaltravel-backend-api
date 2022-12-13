<?php

namespace App\Http\Resources;

use App\Models\Contract;
use App\Classes\GcContractHelper;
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
        //$contractData = Contract::calculateStateStatus($contractData);
        $contractData['property']['price'] = PropertyResource::getPriceParsedData($contractData['property']);
        $contractData['property']['nightrestriction'] = PropertyResource::getNightRestrictionsParsedData($contractData['property']);
        $contractData['short_booking_conditions'] = $this->getShortBookingConditions($contractData);
        $contractData['buttons'] = Contract::GetButtons($contractData);
        $contractData['requiredFields'] = Contract::requiredFields($contractData);
        $contractData['show_accommodation_option'] =
            GcContractHelper::hasPropertyAccommodationOption(
                $contractData['property']['id'],
                $contractData['year']
            );
        $statusKey = $contractData['state']. '_'.$contractData['status'];

        $contractData['contract_status'] = Contract::CONTRACT_STATUS_LABEL[$statusKey];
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
                            $matchDates = self::matchDates($range, $nightrestrictionLowDates[$year])
                        ) {
                            foreach ($matchDates as $matchDate) {
                                // Stored data
                                $type = $shortBookingConditionsArray[$year][$person][$index]['type'] ?? 'prorrata';
                                $costPrice = ceil($range['cost_price'] / 7);
                                $priceManual =
                                    $shortBookingConditionsArray[$year][$person][$index]['price_manual'] ?? $costPrice;
                                $pricePenaltyEnable =
                                    $shortBookingConditionsArray[$year][$person][$index]['price_penalty_enable'] ?? 1;
                                $currentShortBookingConditions['dates'] =
                                    date("d-m-Y", strtotime($matchDate['fecha_ini'])) . ' - ' .
                                    date("d-m-Y", strtotime($matchDate['fecha_fin']));
                                $currentShortBookingConditions['fecha_ini'] = $matchDate['fecha_ini'];
                                $currentShortBookingConditions['fecha_fin'] = $matchDate['fecha_fin'];
                                $currentShortBookingConditions['type'] = $type; // Prorrata / Manual / (empty)
                                $currentShortBookingConditions['cost_price'] = $costPrice;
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
        }

        return $shortBookingConditions;
    }

    /**
     * @param $personPricedata
     * @param $nightrestrictionLowDates
     * @return bool
     */
    public static function matchDates($personPricedata, $nightrestrictionLowDates) {
        $matchDates = [];
        foreach ($nightrestrictionLowDates as $nrRange) {
            $matchDatesFechaIni = false;
            $matchDatesFechaFin = false;
            $nrRangeIni = $nrRange['fecha_ini'];
            $nrRangeIniInTime = strtotime($nrRangeIni);
            $year = date("Y", $nrRangeIniInTime);
            $nrRangeFin = $nrRange['fecha_fin'];
            $nrRangeFinInTime = strtotime($nrRangeFin);
            $personPricedataIni = $personPricedata['fecha_ini'];
            $personPricedataIniInTime = strtotime($personPricedataIni);
            $personPricedataFin = $personPricedata['fecha_fin'];
            $personPricedataFinInTime = strtotime($personPricedataFin);


            if ($nrRangeFinInTime <= $personPricedataIniInTime) {
                // Nada
            } else {
                if ($nrRangeIniInTime <= $personPricedataIniInTime) {
                    $matchDatesFechaIni = date("Y-m-d", $personPricedataIniInTime);
                } elseif ($nrRangeIniInTime < $personPricedataFinInTime) {
                    $matchDatesFechaIni = date("Y-m-d", $nrRangeIniInTime);
                }
            }

            if ($nrRangeIniInTime >= $personPricedataFinInTime) {
                // Nada
            } else {
                if ($nrRangeFinInTime >= $personPricedataFinInTime) {
                    $matchDatesFechaFin = date("Y-m-d", $personPricedataFinInTime);
                } elseif ($nrRangeFinInTime >= $personPricedataIniInTime) {
                    $matchDatesFechaFin = date("Y-m-d", $nrRangeFinInTime);
                }
            }

            if ($matchDatesFechaIni !== false && $matchDatesFechaFin !== false) {
                $matchDates[] = [
                    'fecha_ini' => $matchDatesFechaIni,
                    'fecha_fin' => $matchDatesFechaFin
                ];
            }
            $matchDatesFechaIni = false;
            $matchDatesFechaFin = false;
        }

        return count($matchDates) > 0 ? $matchDates : false;
    }
}
