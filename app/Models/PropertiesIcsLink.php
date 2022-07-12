<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class sail artisan make:request ContractRequest
 *
 * @property int $id
 * @property int $id_propiedad
 * @property string $name
 * @property string $url
 * @property string $type
 * @property string $ignore_dates
 * @property int $enabled
 *
 * @package App\Models
 */
class PropertiesIcsLink extends Model
{
	protected $table = 'ohdi9_avz_properties_ics_links';
	public $timestamps = false;

	protected $casts = [
		'id_propiedad' => 'int',
		'enabled' => 'int'
	];

	protected $fillable = [
		'id_propiedad',
		'name',
		'url',
		'type',
		'ignore_dates',
		'enabled'
	];

    public function property()
    {
        return $this->belongsTo(Property::class, 'id_propiedad');
    }
}
