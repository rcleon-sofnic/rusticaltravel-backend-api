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
}
