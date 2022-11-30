<?php
/*
 *
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author David PERALTA <david.peralta@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Classes;

use App\Models\Contract;
use Illuminate\Support\Facades\App;

class GcContractHelper
{
    const LONG_KEY = '1038946563037569202xjfxsufgvox';
    const CTRL_KEY = '&ctrl=desc001212';
    const RTLH_KEY = '381923e947d&rtlh=00893';
    private const ES = 'es';
    private const EN = 'en';

    /**
     * @param int $id
     * @param string $script
     * @return string
     */
    public static function generarLinkSeguroDePago(
        int $id,
        string $script
    ): string
    {
        $aleatorio = 'session_hash=' . md5(uniqid(mt_rand(), true));
        $query = self::CTRL_KEY . $id . self::RTLH_KEY . $id . 'crc';
        $md5Query = '&long=' . md5(self::LONG_KEY . $query);
        $domain = env('JOOMLA_URL');
        $domain = '&sdesa=' . md5($domain);
        $queryStr = $aleatorio . $query . $md5Query . $domain;
        return env('JOOMLA_URL'). '/' . $script . '.php?' . $queryStr;
    }

    public static function setLanguage($contract) {
        if (!is_array($contract)) {
            $contract = Contract::loadWithRelations($contract);
        }
        $lang = $contract['property']['owners'][0]['communication_language'];
        if (!self::isValidLanguage($lang)) {
            $lang = 'es';
        }
        App::setLocale($lang);
    }

    private static function isValidLanguage($lang){
        return in_array($lang, [self::ES, self::EN]);
    }
}
