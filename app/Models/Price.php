<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Prices
 *
 * @property int $id
 * @property int $id_propiedad
 * @property string $descripcion
 * @property string $descripcion_lnges
 * @property int $year

 *
 * @package App\Models
 */
class Price extends Model
{
    protected $table = 'precios';
    public $timestamps = false;

    /**
     * @return BelongsTo
     */
    public function price()
    {
        return $this->belongsTo(Price::class, 'id_propiedad');
    }

}
