<?php
/*
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author [Name] [LASTNAME] <[email]@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Contract
 *
 * @property int $id
 * @property int $property_id
 * @property int $year
 * @property string $state
 * @property string $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 *
 * @package App\Models
 */
class Contract extends Model
{
	protected $table = 'ohdi9_avz_contracts';

	protected $casts = [
		'property_id' => 'int',
		'year' => 'int'
	];

	protected $fillable = [
		'property_id',
		'year',
		'state',
		'status'
	];

    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id')->with(Property::relations);
    }

    public function contractsHistory()
    {
        return $this->hasMany(ContractHistory::class, 'id', 'id');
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

        // 2. Prepara stored data
        /*
        $contractData['short_booking_conditions'] =
            '{
            "2020": {
                "2": {
                    "dates": "03-01-2020 - 03-04-2020",
                    "type": "prorrata",
                    "price_manual": 0,
                    "price_penalty": 78,
                    "price_penalty_enable": 1
                },
                "6": {
                    "dates": "03-01-2020 - 03-04-2020",
                    "type": "prorrata",
                    "price_manual": 0,
                    "price_penalty": 91,
                    "price_penalty_enable": 1
                }
            },
            "2021": {
                "2": {
                    "dates": "01-09-2021 - 18-12-2021",
                    "type": "prorrata",
                    "price_manual": 0,
                    "price_penalty": 85,
                    "price_penalty_enable": 1
                },
                "6": {
                    "dates": "01-09-2021 - 18-12-2021",
                    "type": "prorrata",
                    "price_manual": 0,
                    "price_penalty": 99,
                    "price_penalty_enable": 1
                }
            },
            "2022": {
                "2": {
                    "dates": "03-01-2022 - 07-04-2022",
                    "type": "manual",
                    "price_manual": 100,
                    "price_penalty": 89,
                    "price_penalty_enable": 1
                },
                "6": {
                    "dates": "03-01-2022 - 07-04-2022",
                    "type": "prorrata",
                    "price_manual": 100,
                    "price_penalty": 105,
                    "price_penalty_enable": 0
                }
            }
        }';
        */

        $shortBookingConditionsArray = json_decode($contractData['short_booking_conditions'], true);


        // 3. Prepare JSON response
        $shortBookingConditions = [];
        if (count($propertyData['price'])) {
            foreach ($propertyData['price'] as $year => $yearPriceData) {
                foreach ($yearPriceData['prices_for_people'] as $person => $personPricedata) {
                    foreach ($personPricedata as $range) {
                        if (isset($nightrestrictionLowDates[$year]) &&
                            self::inRange($range, $nightrestrictionLowDates[$year])
                        ) {
                            // Stored data
                            $type = $shortBookingConditionsArray[$year][$person]['type'] ?? '';
                            $priceManual = $shortBookingConditionsArray[$year][$person]['price_manual'] ?? 0;
                            $pricePenaltyEnable =
                                $shortBookingConditionsArray[$year][$person]['price_penalty_enable'] ?? 0;

                            $shortBookingConditions[$year][$person]['dates'] =
                                date("d-m-Y", strtotime($range['fecha_ini'])) . ' - ' .
                                date("d-m-Y", strtotime($range['fecha_fin']));
                            $shortBookingConditions[$year][$person]['type'] = $type; // Prorrata / Manual / (empty)
                            $shortBookingConditions[$year][$person]['price_manual'] = $priceManual;
                            $shortBookingConditions[$year][$person]['price_penalty'] =
                                ceil($range['sell_price'] / 7);
                            $shortBookingConditions[$year][$person]['price_penalty_enable'] = $pricePenaltyEnable;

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
            if ( $personPricedata['fecha_ini'] >= $nrRange['fecha_ini'] &&
                $personPricedata['fecha_fin'] <= $nrRange['fecha_fin']
            ) {
                return true;
            }
        }
        return false;
    }
}
