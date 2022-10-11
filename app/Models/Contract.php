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
    const STATE_NEW = 'new';
    const STATE_RENOVATION = 'renovation';
    const STATE_PENDING = 'pending';
    const STATE_SIGNED = 'signed';

    const STATUS_PENDING = 'pending';
    const STATUS_READY = 'ready';
    const STATUS_SENT = 'sent';
    const STATUS_FINAL = 'final';

    const NON_UPDATABLE_FIELDS = [
        'property_id',
        'year'
    ];

    protected $table = 'ohdi9_avz_contracts';

    protected $casts = [
        'property_id' => 'int',
        'year' => 'int',
        'long_booking_conditions' => 'array',
        'short_booking_conditions' => 'array',
        'mandatory_additional_costs' => 'array'
    ];

    protected $fillable = [
        'property_id',
        'year',
        'state',
        'status',
        'changeover_day',
        'collaboration_type',
        'changeover_day',
        'changeover_day_lnges',
        'accommodation_options',
        'accommodation_options_lnges',
        'state',
        'status',
        'created_at',
        'updated_at',
        'mandatory_additional_costs',
        'short_booking_conditions',
        'long_booking_conditions',
        'published'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id')->with(Property::relations);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function contractsHistory()
    {
        return $this->hasMany(ContractHistory::class, 'id', 'id');
    }



    /**
     * @param $contractData
     * @return array
     */
    public static function calculateNewStateStatus($contractData): array
    {
        if (self::existsPreviousYear($contractData)){
            $contractData['state'] = self::STATE_RENOVATION;
        }
        $contractData['status'] = self::STATUS_PENDING;
        if (self::allRequiredOk($contractData)){
            $contractData['status'] = self::STATUS_READY;
        }

        return $contractData;
    }

    /**
     * @param $contractData
     * @param Contract $contract
     * @return array
     */
    public static function prepareAndValidateEnteredData($contractData, Contract $contract): array
    {
        foreach (self::NON_UPDATABLE_FIELDS as $removeField) {
            unset($contractData[$removeField]);
        }
        /*
        $keysFromRequest = array_keys($contractData);
        if ( !empty(array_intersect($keysFromRequest, SELF::NON_UPDATABLE_FIELDS))) {
            throw new Exception('Invalid update data');
        }
        */
        $contractData['state'] = $contract->state;
        $contractData['status'] = $contract->status;
        $contractData['year'] = $contract->year;
        $contractData['updated_at'] = date("Y-m-d H:i:s");

        if (in_array($contract->state, [Contract::STATE_NEW, Contract::STATE_RENOVATION])) {
            $contractData = Contract::calculateNewStateStatus($contractData);
        }

        return $contractData;
    }

    /**
     * @param $contractData
     * @return bool
     */
    public static function existsPreviousYear($contractData): bool
    {
        return false;
    }

    public static function allRequiredOk($contractData, $contract = false): bool
    {
        return true;
    }
}
