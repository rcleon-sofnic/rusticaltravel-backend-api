<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

/**
 * Class Mailing
 *
 * @property int $id
 * @property string|null $from_email
 * @property string $to
 * @property string $subject
 * @property string $body
 * @property string|null $attachments
 * @property bool $copia_a_rustical
 * @property Carbon|null $createdAt
 * @property Carbon|null $sentAt
 * @property string|null $status
 *
 * @package App\Models
 */
class Mailing extends Model
{
	protected $table = 'ohdi9_avz_mailing';
	public $timestamps = false;

	protected $casts = [
		'copia_a_rustical' => 'bool'
	];

	protected $dates = [
		'createdAt',
		'sentAt'
	];

	protected $fillable = [
		'from_email',
		'to',
		'subject',
		'body',
		'attachments',
		'copia_a_rustical',
		'createdAt',
		'sentAt',
		'status'
	];
}
