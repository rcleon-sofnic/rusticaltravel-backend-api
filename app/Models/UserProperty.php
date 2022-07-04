<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Class UserProperty
 *
 * @property int $user_id
 * @property int $id_propiedad
 * @property int $role_id
 * @property int $principal
 * @property string $notes
 * @property string $notes_es
 * @property int $is_automatic_public_notes_es
 * @property string $private_notes
 * @property string $visible_fields
 * @property int $auto_check_in
 * @property int $pre_liaison
 *
 * @property Ohdi9AvzUser $ohdi9_avz_user
 *
 * @package App\Models
 */
class UserProperty extends Model
{
	protected $table = 'ohdi9_avz_users_properties';
	public $incrementing = false;
	public $timestamps = false;

	protected $casts = [
		'user_id' => 'int',
		'id_propiedad' => 'int',
		'role_id' => 'int',
		'principal' => 'int',
		'is_automatic_public_notes_es' => 'int',
		'auto_check_in' => 'int',
		'pre_liaison' => 'int'
	];

	protected $fillable = [
		'principal',
		'notes',
		'notes_es',
		'is_automatic_public_notes_es',
		'private_notes',
		'visible_fields',
		'auto_check_in',
		'pre_liaison'
	];

	public function ohdi9_avz_user()
	{
		return $this->belongsTo(Ohdi9AvzUser::class, 'user_id');
	}
}
