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

use App\Http\Resources\ContractResource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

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

    const REPLICATABLE_FIELDS = [
        'changeover_day',
        'collaboration_type',
        'changeover_day',
        'changeover_day_lnges',
        'accommodation_options',
        'accommodation_options_lnges',
        'mandatory_additional_costs',
        'short_booking_conditions',
        'long_booking_conditions'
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

    public static function retrieveDefaultInfo($contractData): array
    {
        // Copy property static fields to contract only if new contract in new contract system
        if ($contractDataLastYear = self::existsPreviousYear($contractData)) {
            $contractData = self::addLastYearInfoToRequest($contractData, $contractDataLastYear);
        } else {
            $propertyData = Property::loadByIdWithRelations($contractData['property_id']);
            $contractData['changeover_day'] = $propertyData['price'][$contractData['year']]['changeover_day'] ?? '';
            $contractData['changeover_day_lnges'] =
                $propertyData['price'][$contractData['year']]['changeover_day_lnges'] ?? '';
        }

        return Contract::calculateNewStateStatus($contractData);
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
    public static function prepareAndValidateEnteredData($contractData, Contract $contract, $request): array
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

        if ($request->getMethod() == 'POST' &&
            in_array($contract->state, [Contract::STATE_NEW, Contract::STATE_RENOVATION])
        ) {
            $contractData = Contract::calculateNewStateStatus($contractData);
        }

        return $contractData;
    }

    /**
     * @param $contractData
     * @return int
     */
    public static function existsPreviousYear($contractData)
    {
        $result  = Contract::where('property_id', $contractData['property_id'])
                        ->where('year', ($contractData['year']-1))
                        ->first();

        return $result ?: false;
    }

    public static function allRequiredOk($contractData, $contract = false): bool
    {
        return false;
    }

    /**
     * Return array with model load parsed data
     *
     * @param int $id
     * @return mixed
     */
    public static function loadByIdWithRelations(int $id): mixed
    {
        $contract = Contract::find($id);
        $contractResource = new ContractResource($contract->load('property'));
        $contractData = $contractResource->toArray(new Request());
        return json_decode(json_encode($contractData), true);
    }

    /**
     * @param array $contract
     * @param $contractLastYear
     * @return array
     */
    public static function addLastYearInfoToRequest(array $contract, $contractLastYear): array
    {
        foreach (self::REPLICATABLE_FIELDS as $field) {
            $contract[$field] = $contractLastYear->{$field};
        }

        return $contract;
    }
}
