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
 * @property Carbon $created_at
 * @property string $type
 * @property message $message
 * @property string $content
 * @property string|null $contract_file_path
 *
 * @package App\Models
 */
class ContractHistory extends Model
{
	protected $table = 'ohdi9_avz_contract_history';
	public $timestamps = false;

	protected $casts = [
		'property_id' => 'int'
	];

	protected $fillable = [
		'property_id',
		'type',
		'content',
        'message',
        'contract_file_path'
	];

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'id');
    }
}
