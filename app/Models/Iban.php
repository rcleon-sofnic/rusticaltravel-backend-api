<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Iban
 *
 * @property int $id
 * @property string $titular
 * @property string $iban
 *
 * @package App\Models
 */
class Iban extends Model
{
	protected $table = 'ohdi9_avz_contabilidad_ibans';
	public $timestamps = false;

	protected $fillable = [
		'titular',
		'iban'
	];

    public function property()
    {
        return $this->belongsTo(Property::class, 'iban_id');
    }
}
