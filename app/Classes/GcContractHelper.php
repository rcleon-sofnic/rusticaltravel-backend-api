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
use App\Models\Template;

class GcContractHelper
{
    const LONG_KEY = '1038946563037569202xjfxsufgvox';
    const CTRL_KEY = '&ctrl=desc001212';
    const RTLH_KEY = '381923e947d&rtlh=00893';

    /**
     * @param int $id
     * @param bool $script
     * @return array|string|string[]|void
     */
    public static function generarLinkSeguroDePago(
        int $id,
        bool $script
    ) {
        $aleatorio = 'session_hash=' . md5(uniqid(mt_rand(), true));
        $query = self::CTRL_KEY . $id . self::RTLH_KEY . $id . 'crc';
        $md5Query = '&long=' . md5(self::LONG_KEY . $query);
        $domain = env('JOOMLA_URL');
        $domain = '&sdesa=' . md5($domain);
        $queryStr = $aleatorio . $query . $md5Query . $domain;
        return JURI::root() . $script . '.php?' . $queryStr;
    }

}
