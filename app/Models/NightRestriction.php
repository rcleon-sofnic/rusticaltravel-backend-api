<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class NightRestriction
 *
 * @property int $id
 * @property int $id_propiedad
 * @property int $year
 * @property Carbon $fecha_ini
 * @property Carbon $fecha_fin
 * @property string $mode
 * @property int $gaps
 * @property int $special
 *
 * @package App\Models
 */
class NightRestriction extends Model
{
	protected $table = 'ohdi9_avz_properties_precios_nightrestriciondates_new';
	public $timestamps = false;

	protected $casts = [
		'id_propiedad' => 'int',
		'year' => 'int',
		'gaps' => 'int',
		'special' => 'int'
	];

	protected $dates = [
		'fecha_ini',
		'fecha_fin'
	];

	protected $fillable = [
		'id_propiedad',
		'year',
		'fecha_ini',
		'fecha_fin',
		'mode',
		'gaps',
		'special'
	];

    /**
     * @return BelongsTo
     */
    public function price()
    {
        return $this->belongsTo(Price::class, 'id_propiedad');
    }
}
