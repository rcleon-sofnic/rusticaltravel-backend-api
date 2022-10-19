<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Owner
 *
 * @property int $id
 * @property int $old_id
 * @property int $agent_id
 * @property string $name
 * @property string|null $given_name
 * @property string $username
 * @property string $email
 * @property int $sin_email
 * @property string $password
 * @property string $owner_update
 * @property string $usertype
 * @property int $block
 * @property int|null $sendEmail
 * @property Carbon|null $registerDate
 * @property Carbon|null $lastvisitDate
 * @property string $activation
 * @property string $params
 * @property Carbon|null $lastResetTime
 * @property int $resetCount
 * @property int $gid
 * @property int $need_approval
 * @property string $phone1
 * @property string $phone1_notes
 * @property string $phone2
 * @property string $phone2_notes
 * @property string $password_backend
 * @property string $best_way_to_contact
 * @property string $otherdetails
 * @property string $notesowner
 * @property string $resto_campos
 * @property Carbon|null $last_reminder_date
 * @property string $info_on_updates
 * @property string $language
 * @property int $requireReset
 * @property string|null $other_information
 * @property string|null $other_emails
 * @property Carbon|null $access_given
 * @property int $politica_privacidad_aceptada
 * @property string $communication_language
 * @property string $docid_type
 * @property string $docid_value
 * @property string $address
 * @property int $company
 * @property string $company_name
 * @property string $company_docid_type
 * @property string $company_address
 * @property string $company_docid_value
 *
 * @property Collection|Ohdi9AvzUsersLanguage[] $ohdi9_avz_users_languages
 * @property Collection|Ohdi9AvzUsersProperty[] $ohdi9_avz_users_properties
 *
 * @package App\Models
 */
class Owner extends Model
{
	protected $table = 'ohdi9_avz_users';
	public $timestamps = false;

	protected $casts = [
		'old_id' => 'int',
		'agent_id' => 'int',
		'sin_email' => 'int',
		'block' => 'int',
		'sendEmail' => 'int',
		'resetCount' => 'int',
		'gid' => 'int',
		'need_approval' => 'int',
		'requireReset' => 'int',
		'politica_privacidad_aceptada' => 'int',
        'company' => 'int'
	];

	protected $dates = [
		'registerDate',
		'lastvisitDate',
		'lastResetTime',
		'last_reminder_date',
		'access_given'
	];

	protected $hidden = [
		'password'
	];

	protected $fillable = [
		'old_id',
		'agent_id',
		'name',
		'given_name',
		'username',
		'email',
		'sin_email',
		'password',
		'owner_update',
		'usertype',
		'block',
		'sendEmail',
		'registerDate',
		'lastvisitDate',
		'activation',
		'params',
		'lastResetTime',
		'resetCount',
		'gid',
		'need_approval',
		'phone1',
		'phone1_notes',
		'phone2',
		'phone2_notes',
		'password_backend',
		'best_way_to_contact',
		'otherdetails',
		'notesowner',
		'resto_campos',
		'last_reminder_date',
		'info_on_updates',
		'language',
		'requireReset',
		'other_information',
		'other_emails',
		'access_given',
		'politica_privacidad_aceptada',
        'communication_language',
        'docid_type',
        'docid_value',
        'address',
        'company',
        'company_name',
        'company_docid_type',
        'company_address',
        'company_docid_value'
	];

    /*
	public function ohdi9_avz_users_languages()
	{
		return $this->hasMany(Ohdi9AvzUsersLanguage::class, 'user_id');
	}

	public function ohdi9_avz_users_properties()
	{
		return $this->hasMany(Ohdi9AvzUsersProperty::class, 'user_id');
	}
    */
}
