<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class ContractHistory
 *
 * @property int $id
 * @property int $property_id
 * @property int $contract_id
 * @property int $year
 * @property Carbon $created_at
 * @property string $type
 * @property message $message
 * @property string $content
 *
 * @package App\Models
 */
class ContractHistory extends Model
{
	protected $table = 'ohdi9_avz_contract_history';
	public $timestamps = false;

	protected $casts = [
		'property_id' => 'int',
        'contract_id' => 'int',
        'year' => 'int'
	];

	protected $fillable = [
		'property_id',
        'contract_id',
        'year',
		'type',
		'content',
        'message'
	];

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'id');
    }
}
