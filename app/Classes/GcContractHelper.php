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
use Illuminate\Support\Facades\DB;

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
        string $script,
        $saveToDb = false,
        $type = 'booking_system'
    ): string
    {
        $aleatorio = 'session_hash=' . md5(uniqid(mt_rand(), true));
        $query = self::CTRL_KEY . $id . self::RTLH_KEY . $id . 'crc';
        $md5Query = '&long=' . md5(self::LONG_KEY . $query);
        $domain = env('JOOMLA_URL');
        $domain = '&sdesa=' . md5($domain);
        $queryStr = $aleatorio . $query . $md5Query . $domain;
        $linkSeguro = env('JOOMLA_URL'). '/' . $script . '.php?' . $queryStr;
        if ($saveToDb){
            $encontrado = false;
            do {
                $linkSeguroId = self::randomString(12);
                $query = "SELECT * FROM ohdi9_avz_reservas_secure_payment_links WHERE url_id='$linkSeguroId'";
                $res = DB::select($query);
                if ($res){
                    $encontrado = true;
                }
            } while ($encontrado == true);

            $query = "INSERT INTO ohdi9_avz_reservas_secure_payment_links SET
                        id_pago = '$id',
                        url_id='$linkSeguroId',
                        url='$queryStr',
                        created_at='".date("Y-m-d H:i:s")."'";
            try {
                DB::statement($query);
            }
            catch (Exception $e){
                echo $e->getMessage();
                die;
            }
            $linkSeguro = env('JOOMLA_URL'). '/' . $type . '/' . $linkSeguroId;
            // Remove duplicated paths
            $linkSeguro = str_replace($type . '/' . $type, $type, $linkSeguro);
        }
        return $linkSeguro;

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

    public static function randomString($longitud, $toUpper = false)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $randstring = '';
        for ($i = 0; $i < $longitud; $i++) {
            $randstring.= $characters[rand(0, strlen($characters) - 1)];
        }
        if ($toUpper) $randstring = strtoupper($randstring);
        return $randstring;
    }

    /**
     * @param int $idPropiedad
     * @param $year
     * @return bool|void
     */
    public static function hasPropertyAccommodationOption(int $idPropiedad, $year)
    {
        $fechaIni = $year."-01-01 00:00:00";
        $fechaFin = $year."-12-31 00:00:00";
        $query = "
            SELECT count(*) as count
            FROM precios
            WHERE id_propiedad= $idPropiedad AND year = '$year' AND texto_personas !=''";
        try {
            $res = DB::select($query);
        } catch (Exception $e){
            echo $e->getMessage();
            die;
        }

        return $res[0]->count > 0;
    }
}
