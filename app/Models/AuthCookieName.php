<?php
/**
 * AuthCookieName Model.
 */
namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

/**
 * Class AuthCookieName
 *
 * @property int $extension_id
 * @property int $package_id
 * @property string $name
 * @property string $type
 * @property string $element
 * @property string $folder
 * @property int $client_id
 * @property int $enabled
 * @property int $access
 * @property int $protected
 * @property string $manifest_cache
 * @property string $params
 * @property string $custom_data
 * @property string $system_data
 * @property int $checked_out
 * @property Carbon $checked_out_time
 * @property int|null $ordering
 * @property int|null $state
 *
 * @package App\Models
 */
class AuthCookieName extends Model
{
    const COOKIE_NAME_PLUGIN_TO_MATCH = 'plg_authentication_ebolution';
    const COOKIE_NAME_FIELD = 'params';
    const COOKIE_NAME_KEY = 'cookie_name';
    const COOKIE_NAME_BACK_SUFFIX = '_J';


	protected $table = 'ohdi9_extensions';
	protected $primaryKey = 'extension_id';
	public $timestamps = false;

	protected $casts = [
		'package_id' => 'int',
		'client_id' => 'int',
		'enabled' => 'int',
		'access' => 'int',
		'protected' => 'int',
		'checked_out' => 'int',
		'ordering' => 'int',
		'state' => 'int'
	];

	protected $dates = [
		'checked_out_time'
	];

	protected $fillable = [
		'package_id',
		'name',
		'type',
		'element',
		'folder',
		'client_id',
		'enabled',
		'access',
		'protected',
		'manifest_cache',
		'params',
		'custom_data',
		'system_data',
		'checked_out',
		'checked_out_time',
		'ordering',
		'state'
	];

    /**
     * Return cookie name from joomla extension plugin cookie params
     *
     * @return false|string
     */
    public static function getCookie()
    {
        // TODO pasarlo a config general
        // $extensionName = Config::get('siteVars.AUTH_COOKIE_NAME_EXTENSION_NAME');
        $extensionName = self::COOKIE_NAME_PLUGIN_TO_MATCH;
        $extensionData = self::whereName($extensionName)->first();

        $cookieData = $extensionData->{self::COOKIE_NAME_FIELD} ?? false;
        if (!$cookieData) {
            return false;
        }
        $cookieData = json_decode($cookieData, true);
        if (! isset($cookieData[self::COOKIE_NAME_KEY]) || empty($cookieData[self::COOKIE_NAME_KEY])) {
            return false;
        }

        return [
            'cookie_name_front' => (string)$cookieData[self::COOKIE_NAME_KEY],
            'cookie_name_back' => (string)$cookieData[self::COOKIE_NAME_KEY].self::COOKIE_NAME_BACK_SUFFIX,
        ];
    }

    public static function checkTokenAccess($token)
    {
        $allowedUserIds = env("COOKIE_ALLOW_USER_IDS");
        $query = "
            SELECT *
            FROM ohdi9_session
            WHERE userid IN ($allowedUserIds) AND session_id = '".$token."'";
        try {
            $res = DB::select($query);
        } catch (\App\Exception\ApplicationException $e) {
            $res = [];
        }

        if (count($res) == 1 ) {
            return true;
        }

        return false;

    }

}
