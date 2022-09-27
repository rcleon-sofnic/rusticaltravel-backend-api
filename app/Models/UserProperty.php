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
 * @property Owner $ohdi9_avz_user
 *
 * @package App\Models
 */
class UserProperty extends Model
{
    const ROLE_ID_BOOKING_MANAGER = 1;
    const ROLE_ID_CONTRACTS = 2;
    const ROLE_ID_MEET_AND_GREET = 3;
    const ROLE_ID_CUSTOMER_CARE = 4;
    const ROLE_ID_LIAISON = 5;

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

	public function owners()
	{
		return $this->belongsTo(Owner::class, 'user_id');
	}
}
