<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Template
 *
 * @property int $id
 * @property string $nombre
 * @property string $nombre_lnges
 * @property string $tipo
 * @property string $asunto
 * @property string $asunto_lnges
 * @property string $cuerpo
 * @property string $cuerpo_lnges
 * @property string $cuerpo_invoice
 *
 * @package App\Models
 */
class Template extends Model
{
    const PDF_templates = [
        0 => 54,
        1 => 55,
        2 => 59,
        3 => 64,
        4 => 71,
        5 => 79,
        6 => 80,
        7 => 81,
        8 => 82,
        9 => 83,
        10 => 84,
    ];

    const Email_templates = [
        Contract::TYPE_DRAFT => 85,
        Contract::TYPE_INITIAL => 86,
        Contract::TYPE_RENOVATION => 88,
        Contract::TYPE_MODIFICATION => 89,
    ];

    protected $table = 'ohdi9_avz_templates';
	public $timestamps = false;

	protected $fillable = [
		'nombre',
		'nombre_lnges',
		'tipo',
		'asunto',
		'asunto_lnges',
		'cuerpo',
		'cuerpo_lnges',
		'cuerpo_invoice'
	];
}
