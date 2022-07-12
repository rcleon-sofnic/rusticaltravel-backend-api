<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class Phrase
 *
 * @property int $id
 * @property string $nombre
 * @property string $descripcion
 * @property string $tipo
 * @property int $ordering
 *
 * @package App\Models
 */
class Phrase extends Model
{
	protected $table = 'ohdi9_avz_templates_subtemplates';
	public $timestamps = false;

	protected $casts = [
		'ordering' => 'int'
	];

	protected $fillable = [
		'nombre',
		'descripcion',
		'tipo',
		'ordering'
	];
}
