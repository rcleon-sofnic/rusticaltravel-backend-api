<?php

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
        return $this->belongsTo(Property::class, 'property_id');
    }
}
