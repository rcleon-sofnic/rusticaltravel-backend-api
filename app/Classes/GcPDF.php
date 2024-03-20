<?php
/*
 *
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Classes;

use App\Exceptions\ApplicationException;
use App\Models\Contract;
use App\Models\ContractHistory;
use App\Models\Template;
use DateTime;
use DateTimeZone;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;

class GcPDF
{
    private $hasNightRestrictionLow = false;

    /**
     * Create contract PDF.
     *
     * @param Contract $contract
     *
     * @return JsonResponse
     */
    public function pdf(Contract $contract, string $type)
    {
        $contractData = Contract::loadWithRelations($contract);
        return $this->generatePdf($contractData, $type);
    }

    public function pdfFromContent(string $content, string $type, bool $saveToFile = true)
    {
        return $this->generatePdf($content, $type, $saveToFile);
    }

    /**
    * Create contract PDF.
    *
    * @return JsonResponse
    */
    private function generatePdf(mixed $contract, string $type, bool $saveToFile = false)
    {
        if (!is_array($contract)) {
            $contract = json_decode($contract, true);
        }
        GcContractHelper::setLanguage($contract);
        $this->hasNightRestrictionLow = false;
        // generar HTML para pasarlo en el endpoint
        $html = $this->getHtmlHeader($type);
        $html .= $this->getHtmlParte0($contract);   //Firmantes
        $html .= $this->getHtmlParte1($contract);   //Modalidad
        $html .= $this->getHtmlParte2($contract);   //Tipos colaboracion
        $html .= $this->getHtmlParte3($contract);   //Restricciones
        $html .= "<pagebreak />";
        $html .= $this->getHtmlParte4($contract);   //Tarifas
        $html .= $this->getHtmlParte5($contract);   //Fianzas
        $html .= $this->getHtmlParte6($contract);   //Formas pago
        $html .= $this->getHtmlParte7($contract);   //Cancelaciones
        $html .= $this->getHtmlParte8($contract);   //Hora entrada-salida
        $html .= $this->getHtmlParte9($contract);   //Mascotas
        $html .= $this->getHtmlParte10($contract);  //Clausulas especiales
        $html .= $this->getHtmlFooter();
//echo $html; die;
        if (env('SEND_PDF_CONFIG')) {
            $data = $this->getConfigPDFData();
        }
        $data['html'] = $html;
        $data['filename'] = $this->getFileName($contract, $type);

        $result = $this->getPDFCurl($data);
        // TODO uncomment next line to test PDF if getPDFCurl not work in local env
        //$result = 'data:application/pdf;base64,JVBERi0xLjcKCjEgMCBvYmogICUgZW50cnkgcG9pbnQKPDwKICAvVHlwZSAvQ2F0YWxvZwogIC9QYWdlcyAyIDAgUgo+PgplbmRvYmoKCjIgMCBvYmoKPDwKICAvVHlwZSAvUGFnZXMKICAvTWVkaWFCb3ggWyAwIDAgMjAwIDIwMCBdCiAgL0NvdW50IDEKICAvS2lkcyBbIDMgMCBSIF0KPj4KZW5kb2JqCgozIDAgb2JqCjw8CiAgL1R5cGUgL1BhZ2UKICAvUGFyZW50IDIgMCBSCiAgL1Jlc291cmNlcyA8PAogICAgL0ZvbnQgPDwKICAgICAgL0YxIDQgMCBSIAogICAgPj4KICA+PgogIC9Db250ZW50cyA1IDAgUgo+PgplbmRvYmoKCjQgMCBvYmoKPDwKICAvVHlwZSAvRm9udAogIC9TdWJ0eXBlIC9UeXBlMQogIC9CYXNlRm9udCAvVGltZXMtUm9tYW4KPj4KZW5kb2JqCgo1IDAgb2JqICAlIHBhZ2UgY29udGVudAo8PAogIC9MZW5ndGggNDQKPj4Kc3RyZWFtCkJUCjcwIDUwIFRECi9GMSAxMiBUZgooSGVsbG8sIHdvcmxkISkgVGoKRVQKZW5kc3RyZWFtCmVuZG9iagoKeHJlZgowIDYKMDAwMDAwMDAwMCA2NTUzNSBmIAowMDAwMDAwMDEwIDAwMDAwIG4gCjAwMDAwMDAwNzkgMDAwMDAgbiAKMDAwMDAwMDE3MyAwMDAwMCBuIAowMDAwMDAwMzAxIDAwMDAwIG4gCjAwMDAwMDAzODAgMDAwMDAgbiAKdHJhaWxlcgo8PAogIC9TaXplIDYKICAvUm9vdCAxIDAgUgo+PgpzdGFydHhyZWYKNDkyCiUlRU9G';
        if (!$result) {
            return response()->json(['message' => 'ERROR getPDFCurl'], 200);
        }

        // TODO only on local env (in PROD this code causes permission issues)
        if (env('APP_ENV')=='local' && !is_dir(env('PATH_PDF'). '/')) {
            mkdir(env('PATH_PDF'), 0755,  true);
        }

        if (env('APP_ENV')=='local' || $saveToFile) {
            if (is_writable(env('PATH_PDF'). '/')) {
                file_put_contents(env('PATH_PDF'). '/' . $data['filename'], $result);
            }
        }
        return response()->json([
            'data' => [
                'pdf' => base64_encode($result),
                'file' => env('PATH_PDF'). '/' .$data['filename'],
                'file_url' => env('JOOMLA_URL'). env('PDF_FOLDER') .$data['filename'],
                'file_name' => $data['filename']
            ]
        ], 200);
    }

    private function bathSeasonDay($bathSeasonFrom)
    {
        if (is_numeric($bathSeasonFrom)) {
            if (App::getLocale()=='en') {
                $ends = array('th', 'st', 'nd', 'rd', 'th', 'th', 'th', 'th', 'th', 'th');
                if (($bathSeasonFrom % 100) >= 11 && ($bathSeasonFrom % 100) <= 13)
                    return $bathSeasonFrom . 'th';
                else
                    return $bathSeasonFrom . $ends[$bathSeasonFrom % 10];
            } else {
                return 'el ' . $bathSeasonFrom;
            }
        }
        $bathSeasonFrom = strtolower($bathSeasonFrom=='FIRST'?'beginning':$bathSeasonFrom);
        return __($bathSeasonFrom);
    }
    private function bathSeasonMonth($bathSeasonFromMonth)
    {
        $month = $this->formatDate(date('Y') . '-' . ($bathSeasonFromMonth + 1) . '-1', 'F');
        if (App::getLocale()=='es') {
            return __(strtolower($month));
        }
        return $month;
    }
    private function bathSeasonText()
    {
        return __(', weather permiting');
    }

    private function formatDate($date, $format = 'd/m/Y')
    {
        $dt = new DateTime($date);
        return __($dt->setTimezone(new DateTimeZone('Europe/Madrid'))->format(__($format)));
    }
    private function formatDateLong($date)
    {
        $dt = new DateTime($date);
        return ($dt->setTimezone(new DateTimeZone('Europe/Madrid'))->format('d')). ' ' .
              __($dt->setTimezone(new DateTimeZone('Europe/Madrid'))->format( 'F')) . ' ' .
              ($dt->setTimezone(new DateTimeZone('Europe/Madrid'))->format( 'Y'));
    }

    /**
     * Get template
     *
     * @param int $id
     * @return string
     */
    private function getTemplate($id, $params = null, $templs = null) {
        $template = Template::find($id);
        $html = $template->cuerpo; //EN
        if (App::isLocale('es')) {
            $html = $template->cuerpo_lnges; //ES
        }

        if (isset($params)) {
            foreach ($params as $key => $value) {
                if (is_array($value)) {
                    $value = implode("<br>", $value);
                }
                $html = str_replace($key, $value, $html);
            }
        }
        if (isset($templs)) {
            foreach ($templs as $key => $val) {
                $key_fin = str_replace('#', '/', $key);
                $s1 = explode($key, $html);
                try {
                    $s2 = explode($key_fin, $s1[1]);
                } catch (\Exception $e) {
                    throw new ApplicationException( $e->getMessage().' - '.$key.' - '.$key_fin, 500);
                }
                unset($s2[0]);
                $html = implode(" ", array_merge([$s1[0]], [$s2[1]]));
            }
        }

        return $html;
    }

    /**
     * @throws ApplicationException
     */
    private function getHtmlParte0($contract)
    {
        $propertyGcColaborator = __($contract['property']['gc_colaborator']); // OWNER - MANAGER
        $ownerInfo = $contract['property']['owners'][0];

        $ownerName = $ownerInfo['name'];
        $ownerDocType = $ownerInfo['docid_type'];
        $ownerDocValue = $ownerInfo['docid_value'];

        if ($contract['property']['gc_entity'] == GcEntity::Empresa) {
            if ($ownerInfo['company'] == 0) {
                throw new ApplicationException("Intentado crear un contrato con una empresa sin los datos de la empresa", 500);
            }
            $ownerName = $ownerInfo['company_name'];
            $ownerDocType = $ownerInfo['company_docid_value'];
            $ownerDocValue = $ownerInfo['company_docid_type'];
        }
        $numeroRegistroTurismo = null;
        if ($contract['property']['gc_tourism_record_status']) {
            $numeroRegistroTurismo = ($contract['property']['gc_tourism_record_status']==1?__('in process'):null);
            $numeroRegistroTurismo = ($contract['property']['gc_tourism_record_status']==2?
                (isset($contract['property']['gc_tourism_record']) && !empty($contract['property']['gc_tourism_record'])?
                    $contract['property']['gc_tourism_record']:
                    null):
                $numeroRegistroTurismo);
        }
        $ownerDocValue = ($ownerDocValue==''?null:$ownerDocValue);
        $gps_notes = ($contract['property']['address']==''?null:$contract['property']['address']);

        $params['{{PROPERTY_NAME}}'] = $contract['property']['name'];
        $params['{{ROL_CONTRACT_NAME}}'] = $ownerName;
        $params['{{TIPO_ID_DOCUMENT}}'] = $ownerDocType;
        $params['{{NUMERO_ID_DOCUMENT}}'] = ($ownerDocValue??'<span style="text-decoration: underline;">XXXXXXXXXXXX</span>');
        $params['{{PROPERTY_GC_COLABORATOR}}'] = $propertyGcColaborator;
        $params['{{NUMERO_REGISTRO_TURISMO}}'] = ($numeroRegistroTurismo??'<span style="text-decoration: underline;">XXXXXXXXXXXX</span>');
        $params['{{PROPERTY_ADDRESS_GPS_COORDINATES}}'] = ($gps_notes??'<span style="text-decoration: underline;">XXXXXXXXXXXX</span>');
        return $this->getTemplate(Template::PDF_templates[0], $params);
    }

    private function getHtmlParte1($contract)
    {
        $params = [];
        $remove['{{#COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}'] = '';
        $remove['{{#COMUNICACION_ELEGIDA|SINCRONIZACION}}'] = '';
        $remove['{{#COMUNICACION_ELEGIDA|MANUAL}}'] = '';

        if ($contract['property']['gc_availavility_communication'] == GcAvailavitityComunication::Gestor) { //gestor de propietarios
            $params['{{#COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}'] = '';
            $params['{{/COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}'] = '';
            unset($remove['{{#COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}']);
        }
        if ($contract['property']['gc_availavility_communication'] == GcAvailavitityComunication::Ical) { //sincronizacion-ical
            $params['{{#COMUNICACION_ELEGIDA|SINCRONIZACION}}'] = '';
            $params['{{/COMUNICACION_ELEGIDA|SINCRONIZACION}}'] = '';
            unset($remove['{{#COMUNICACION_ELEGIDA|SINCRONIZACION}}']);
        }
        if ($contract['property']['gc_availavility_communication'] == GcAvailavitityComunication::Email) { //manual-email
            $params['{{#COMUNICACION_ELEGIDA|MANUAL}}'] = '';
            $params['{{/COMUNICACION_ELEGIDA|MANUAL}}'] = '';
            unset($remove['{{#COMUNICACION_ELEGIDA|MANUAL}}']);
        }
        return $this->getTemplate(Template::PDF_templates[1], $params, $remove);
    }

    private function getHtmlParte2($contract)
    {
        $params = $remove = [];
        $colTypes  = ['HOLD_FIRST',  'REPORT_AND_SELL',  'JUST_SELL'];
        foreach ($colTypes as $ct) {
            $remove['{{#MODALIDAD_ELEGIDA|' . $ct . '}}'] = '';
        }
        $index = 0;
        $contract['collaboration_type'] = $contract['collaboration_type']??[];
        foreach ($contract['collaboration_type'] as $ct) {
            if (array_search($ct['collaborationType'], $colTypes)!==false) {
                $index++;
                $date_from = $this->formatDate($ct['dates']['from']);
                $date_to = $this->formatDate($ct['dates']['to']);

                $params['{{FECHAS_MODALIDAD|'.$ct['collaborationType'].'}}'][$index] = ' '. __('From').' '.$date_from.' '.__('To').' '.$date_to;
                unset($remove['{{#MODALIDAD_ELEGIDA|'.$ct['collaborationType'].'}}']); // si se rellena no hay que quitar el bloque entero, solo las etiquetas
                $params['{{#MODALIDAD_ELEGIDA|'.$ct['collaborationType'].'}}'] = '';
                $params['{{/MODALIDAD_ELEGIDA|'.$ct['collaborationType'].'}}'] = '';
                if (!count($params['{{FECHA_CADUCIDAD_MODALIDAD|'.$ct['collaborationType'].'}}']??[])) {
                    $remove['{{#FECHA_CADUCIDAD_INFORMADA|'.$ct['collaborationType'].'}}'] = '';
                }
                if (isset($ct['expiration']) && $ct['expiration']) {
                    $expiration_date = $this->formatDate($ct['expiration']);
                    $params['{{FECHA_CADUCIDAD_MODALIDAD|'.$ct['collaborationType'].'}}'][$index] = $expiration_date .
                        ' ('.__('For range'). strtolower($params['{{FECHAS_MODALIDAD|'.$ct['collaborationType'].'}}'][$index]).')';
                    unset($remove['{{#FECHA_CADUCIDAD_INFORMADA|'.$ct['collaborationType'].'}}']); // si se rellena no hay que quitar el bloque entero, solo las etiquetas
                    $params['{{#FECHA_CADUCIDAD_INFORMADA|'.$ct['collaborationType'].'}}'] = '';
                    $params['{{/FECHA_CADUCIDAD_INFORMADA|'.$ct['collaborationType'].'}}'] = '';
                }
            }
        }
        return $this->getTemplate(Template::PDF_templates[2], $params, $remove);
    }

    private function getHtmlParte3($contract)
    {
        $result_persons = $this->getHtmlRestrictionsPerson($contract['property']['gc_restrictions_on_persons']);
        $result_pool = $this->getHtmlRestrictionsPool($contract['property']['gc_restrictions_on_pool']);
        $result_event = $this->getHtmlRestrictionsEvent($contract['property']['gc_restrictions_on_events']);
        $params = array_merge($result_persons['params'], $result_pool['params'], $result_event['params']);
        $remove = array_merge($result_persons['remove'], $result_pool['remove'], $result_event['remove']);
        $params['{{TABLA_NIGHT_RESTRICTIONS}}'] = $this->getNightRestrictionsTable($contract);
        return $this->getTemplate(Template::PDF_templates[3], $params, $remove);
    }

    private function getHtmlParte4($contract)
    {
        $year = $contract['year'];
        $params['{{PROPERTY_NAME}}'] = $contract['property']['name'];
        $description_field = 'descripcion'.(App::isLocale('es') ? '_lnges' : '');
        $has_acommodation_options = $contract['show_accommodation_option'];
        $acommodation_options_field = 'accommodation_options'.(App::isLocale('es') ? '_lnges' : '');

        $params['{{WEEK_PRICES_TABLES}}'] = '';
        if (isset($contract['property']['price'])) {
            $prices_year = $contract['property']['price'][$year]??null;
        }
        if (isset($prices_year)) {
            $params['{{WEEK_PRICES_TABLES}}'] = $this->getWeekPricesTables($prices_year, $has_acommodation_options);
            if ($prices_year['com1']) {
                $params['{{#PRECIOS_COMISIONABLES}}'] = '';
                $params['{{/PRECIOS_COMISIONABLES}}'] = '';
                $remove['{{#PRECIOS_NO_COMISIONABLES}}'] = '';
            } else {
                $params['{{#PRECIOS_NO_COMISIONABLES}}'] = '';
                $params['{{/PRECIOS_NO_COMISIONABLES}}'] = '';
                $remove['{{#PRECIOS_COMISIONABLES}}'] = '';
            }
            $params['{{PRICE_YEAR_DESCRIPTION}}'] = $prices_year[$description_field];
        } else {
            $remove['{{#PRECIOS_NO_COMISIONABLES}}'] = '';
            $remove['{{#PRECIOS_COMISIONABLES}}'] = '';
            $params['{{PRICE_YEAR_DESCRIPTION}}'] = '';
        }

        $params['{{ACCOMMODATION_OPTIONS}}'] = $contract[$acommodation_options_field];
        if ($has_acommodation_options && $contract[$acommodation_options_field]) {
            $remove['{{#ACCOMMODATION_OPTIONS_NO_INFORMADO}}'] = '';
        } else {
            $params['{{#ACCOMMODATION_OPTIONS_NO_INFORMADO}}'] = '';
            $params['{{/ACCOMMODATION_OPTIONS_NO_INFORMADO}}'] = '';
            $params['{{ACCOMMODATION_OPTIONS}}'] = '';
        }

        $remove['{{#SHORT_BOOKINGS_COMUNICATION}}'] = '';
        if ($this->hasNightRestrictionLow) {
            $params['{{#SHORT_BOOKINGS_COMUNICATION}}'] = '';
            $params['{{/SHORT_BOOKINGS_COMUNICATION}}'] = '';
            unset($remove['{{#SHORT_BOOKINGS_COMUNICATION}}']);
        }

        $params['{{NIGHT_PRICES_TABLES}}'] = $this->getShortBookingConditionsTables($contract);

        if (isset($contract['long_booking_conditions']) && $contract['long_booking_conditions']['reduction']) {
            $reductionText = $this->reductionText();
            $params['<p>'.trim($reductionText).'</p>'] = '';
            $params['{{LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION_RANGES}}'] = $this->getHtmlLongBookingConditionsReductionComunications($contract, $reductionText);
            $params['{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}'] = '';
            $params['{{/LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}'] = '';
            $remove['{{#LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}'] = '';
        } else {
            $params['{{#LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}'] = '';
            $params['{{/LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}'] = '';
            $remove['{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}'] = '';
        }

        if (isset($contract['mandatory_additional_costs']) && $contract['mandatory_additional_costs']['hasAdditionalCost']) {

            if (isset($contract['mandatory_additional_costs']['hasMandatoryCosts']) &&
                $contract['mandatory_additional_costs']['hasMandatoryCosts']) {
                $params['{{CUSTOMER_ADITIONAL_COSTS}}'] = $this->getHtmlMandatoryCosts($contract);
                $remove['{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
            } else {
                $params['{{CUSTOMER_ADITIONAL_COSTS}}'] = '';
                $params['{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
                $params['{{/CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
            }

            if (isset($contract['mandatory_additional_costs']['hasOptionalCosts']) &&
                $contract['mandatory_additional_costs']['hasOptionalCosts']) {
                $params['{{CUSTOMER_OPTIONAL_COSTS}}'] = $this->getHtmlOptionalCosts($contract);
                $params['{{#CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}'] = '';
                $params['{{/CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}'] = '';
            } else {
                $remove['{{#CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}'] = '';
            }

        } else {
            $params['{{CUSTOMER_ADITIONAL_COSTS}}'] = '';
            $params['{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
            $params['{{/CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
            $remove['{{#CUSTOMER_OPTIONAL_COSTS_COMUNICATION}}'] = '';
        }

        return $this->getTemplate(Template::PDF_templates[4], $params, $remove);
    }

    private function getHtmlParte5($contract)
    {
        if (is_numeric($contract['property']['security_deposit']) && $contract['property']['security_deposit'] > 0){
            $params['{{DEPOSIT_VALUE}}'] = $contract['property']['security_deposit'];
            $params['{{#SECURITY_DEPOSIT}}'] = '';
            $params['{{/SECURITY_DEPOSIT}}'] = '';
            $remove['{{#NO_SECURITY_DEPOSIT}}'] = '';

            if ($contract['property']['security_deposit_managed_by_rustical'] == 1) {
                $params['{{#DEPOSIT_ADMINISTERED_RUSTICAL_TRAVEL}}'] = '';
                $params['{{/DEPOSIT_ADMINISTERED_RUSTICAL_TRAVEL}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER}}'] = '';
            } else {
                $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER}}'] = '';
                $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_RUSTICAL_TRAVEL}}'] = '';
                $params['{{DEPOSIT_ADMINISTERED_PROPERTY_OWNER_OTHER}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';

                switch ($contract['property']['security_deposit_cash']) {
                    case GcSecurityDepositCash::Cash:
                        $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                        $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                        unset($remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}']);
                        break;
                    case GcSecurityDepositCash::Card:
                        $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                        $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                        unset($remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}']);
                        break;
                    case GcSecurityDepositCash::Transfer:
                        $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';
                        $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';
                        unset($remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}']);
                        break;
                    case GcSecurityDepositCash::Other:
                        $desc = '';
                        if (isset($contract['property']['security_deposit_cash_other'])) {
                            $desc = $contract['property']['security_deposit_cash_other'][App::getLocale()];
                        }
                        $params['{{DEPOSIT_ADMINISTERED_PROPERTY_OWNER_OTHER}}'] = $desc;
                }
            }

        } else {
            $params['{{#NO_SECURITY_DEPOSIT}}'] = '';
            $params['{{/NO_SECURITY_DEPOSIT}}'] = '';
            $remove['{{#SECURITY_DEPOSIT}}'] = '';
        }

        return $this->getTemplate(Template::PDF_templates[5], $params, $remove);
    }

    private function getHtmlParte6($contract)
    {
        $remove['{{#PAGO_PROPIETARIO_CON_ANTICIPO}}'] = '';

        if ($contract['property']['anticipo'] &&
            is_numeric($contract['property']['anticipo_cantidad']) &&
            $contract['property']['anticipo_cantidad'] > 0) {
            $params['{{PORCENTAJE_PAGO_ANTICIPO}}'] = $contract['property']['anticipo_cantidad'];
            $params['{{#PAGO_PROPIETARIO_CON_ANTICIPO}}'] = '';
            $params['{{/PAGO_PROPIETARIO_CON_ANTICIPO}}'] = '';
            unset($remove['{{#PAGO_PROPIETARIO_CON_ANTICIPO}}']);
        }
        if (is_numeric($contract['property']['dias_pago']) &&
            $contract['property']['dias_pago'] > 0) {
            $params['{{FECHA_PAGO_ANTICIPO_NUMERO_DIAS}}'] = $contract['property']['dias_pago'];
            $params['{{#FECHA_PAGO_ANTICIPADA_INFORMADA}}'] = '';
            $params['{{/FECHA_PAGO_ANTICIPADA_INFORMADA}}'] = '';
            $remove['{{#FECHA_PAGO_ANTICIPADA_NO_INFORMADA}}'] = '';
        } else {
            $params['{{#FECHA_PAGO_ANTICIPADA_NO_INFORMADA}}'] = '';
            $params['{{/FECHA_PAGO_ANTICIPADA_NO_INFORMADA}}'] = '';
            $remove['{{#FECHA_PAGO_ANTICIPADA_INFORMADA}}'] = '';
        }
        if (is_numeric($contract['property']['iban_id']) && $contract['property']['iban_id'] > 0) {
            $params['{{NUMERO_CUENTA_BANCARIA_PROPIETARIO}}'] = $contract['property']['iban']['iban'];
            $params['{{TITULAR_CUENTA_BANCARIA_PROPIETARIO}}'] = $contract['property']['iban']['titular'];
            $params['{{#CUENTA_BANCARIA_PROPIETARIO_INFORMADA}}'] = '';
            $params['{{/CUENTA_BANCARIA_PROPIETARIO_INFORMADA}}'] = '';
            $remove['{{#CUENTA_BANCARIA_PROPIETARIO_NO_INFORMADA}}'] = '';
        } else {
            $params['{{#CUENTA_BANCARIA_PROPIETARIO_NO_INFORMADA}}'] = '';
            $params['{{/CUENTA_BANCARIA_PROPIETARIO_NO_INFORMADA}}'] = '';
            $remove['{{#CUENTA_BANCARIA_PROPIETARIO_INFORMADA}}'] = '';
        }

        return $this->getTemplate(Template::PDF_templates[6], $params, $remove);
    }

    private function getHtmlParte7($contract)
    {
        $remove['{{#POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}'] = '';
        $remove['{{#POLITICA_CANCELACIONES_RESTRICTIVA}}'] = '';
        $remove['{{#POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}'] = '';
        $params['{{POLITICA_CANCELACIONES_PERSONALIZADA}}'] = '';
        switch ($contract['property']['gc_cancellation_policy_owner_type']) {  //Very_Restrictive|Restrictive|Normal|Special
            case GcCancelPolicyOwnerType::VeryRestrictive:
                $params['{{#POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}'] = '';
                $params['{{/POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}'] = '';
                unset($remove['{{#POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}']);
                break;
            case GcCancelPolicyOwnerType::Restrictive:
                $params['{{#POLITICA_CANCELACIONES_RESTRICTIVA}}'] = '';
                $params['{{/POLITICA_CANCELACIONES_RESTRICTIVA}}'] = '';
                unset($remove['{{#POLITICA_CANCELACIONES_RESTRICTIVA}}']);
                break;
            case GcCancelPolicyOwnerType::Normal:
                $params['{{#POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}'] = '';
                $params['{{/POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}'] = '';
                unset($remove['{{#POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}']);
                break;
            case GcCancelPolicyOwnerType::Special:
                $pos = '';
                if (isset($contract['property']['gc_cancellation_policy_owner_special'])) {
                    $pos = '<p>'.($contract['property']['gc_cancellation_policy_owner_special'][App::getLocale()]??'').'</p>';
                }
                $params['{{POLITICA_CANCELACIONES_PERSONALIZADA}}'] = $pos;
                break;
        }

        if (isset($contract['property']['property.cancelation_policies_override']) &&
            $contract['property']['property.cancelation_policies_override']) {
            $pos = '';
            $pos .= '<p>'.__('More than :numDays25 days before, 25% of the total booking value',
                    ['numDays25' => $contract['property']['dias_percent_25']]).';<br>';
            $pos .= __(':numDays_ini to :numDays_fin days before, :percent% of the total booking value',
                    ['numDays_ini' => $contract['property']['dias_percent_50'],
                        'numDays_fin' => $contract['property']['dias_percent_25']-1,
                        'percent' => '50']).';<br>';
            $pos .= __(':numDays_ini to :numDays_fin days before, :percent% of the total booking value',
                    ['numDays_ini' => $contract['property']['dias_percent_75'],
                        'numDays_fin' => $contract['property']['dias_percent_50']-1,
                        'percent' => '75' ]).';<br>';
            $pos .= __('Less than :numDays100 days before, 100% of the total booking value',
                    ['numDays100' => $contract['property']['dias_percent_100']]).'</p>';
            //ESTO NO SE PINTA EN EL PDF?
        }

        return $this->getTemplate(Template::PDF_templates[7], $params, $remove);
    }

    private function getHtmlParte8($contract)
    {
        $params['{{HORA_INICIO_CHECK_IN}}'] = '';
        $params['{{HORA_FIN_CHECK_IN}}'] = '';
        $params['{{HORA_CHECK_OUT}}'] = '';
        $params['{{COSTE_LATE_CHECK_IN}}'] = '';
        $params['{{INFO_ADICIONAL_CHECK_IN_OUT}}'] = '';
        $remove['{{#FLEXIBLE_CHECK_IN_TIME}}'] = '';

        if (isset($contract['property']['gc_check_in_out'])) {
            $params['{{HORA_INICIO_CHECK_IN}}'] = $contract['property']['gc_check_in_out']['checkInFrom']??'';
            $params['{{HORA_FIN_CHECK_IN}}'] = $contract['property']['gc_check_in_out']['checkInTo']??'';
            $params['{{HORA_CHECK_OUT}}'] = $contract['property']['gc_check_in_out']['checkOut']??'';

            if ($contract['property']['gc_check_in_out']['flexibleTime']??0) {
                $params['{{#FLEXIBLE_CHECK_IN_TIME}}'] = '';
                $params['{{/FLEXIBLE_CHECK_IN_TIME}}'] = '';
                unset($remove['{{#FLEXIBLE_CHECK_IN_TIME}}']);
            }
            if ($contract['property']['gc_check_in_out']['lateCheckIn']??0) {
                $desc = '';
                if (isset($contract['property']['gc_check_in_out']['description'])) {
                    $desc = '<p>'.$contract['property']['gc_check_in_out']['description'][App::getLocale()]??''.'</p>';
                }
                $params['{{COSTE_LATE_CHECK_IN}}'] = '<p>'.$desc.'</p>';
            }
            $desc = '';
            if (isset($contract['property']['gc_check_in_out']['additional'])) {
                $desc = '<p>'.$contract['property']['gc_check_in_out']['additional'][App::getLocale()]??''.'</p>';
            }
            $params['{{INFO_ADICIONAL_CHECK_IN_OUT}}'] = '<p>'.$desc.'</p>';
        }
        return $this->getTemplate(Template::PDF_templates[8], $params, $remove);
    }

    private function getHtmlParte9($contract)
    {
        $params['{{CAMPO_COSTES_ADICIONALES_MASCOTAS}}'] = '';
        $params['{{CAMPO_CONDICIONES_PARTICULARES_MASCOTAS}}'] = '';
        $remove['{{#POLITICA_MASCOTAS_UNKOWN}}'] = '';
        $remove['{{#POLITICA_MASCOTAS_NO_ACEPTADAS}}'] = '';
        $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS}}'] = '';

        switch ($contract['property']['pets']) {  // 0 => NO acepta mascotas    1 => Si acepta mascotas       2 => Unknow
            case GcPetPolicy::NoAcepta:
                $params['{{#POLITICA_MASCOTAS_NO_ACEPTADAS}}'] = '';
                $params['{{/POLITICA_MASCOTAS_NO_ACEPTADAS}}'] = '';
                unset($remove['{{#POLITICA_MASCOTAS_NO_ACEPTADAS}}']);
                break;
            case GcPetPolicy::Acepta:
                $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS}}'] = '';
                $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS}}'] = '';
                unset($remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS}}']);
                if (
                    isset($contract['property']['gc_pet_policy_info']['costs']) &&
                    $contract['property']['gc_pet_policy_info']['costs']
                ) {
                    $text = $contract['property']['gc_pet_policy_info']['costsText'][app::getLocale()];
                    $params['{{CAMPO_COSTES_ADICIONALES_MASCOTAS}}'] .= '<p>'.$text.'</p>';
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_COSTES_ADICIONALES}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_CON_COSTES_ADICIONALES}}'] = '';
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_SIN_COSTES_ADICIONALES}}'] = '';
                } else {
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_SIN_COSTES_ADICIONALES}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_SIN_COSTES_ADICIONALES}}'] = '';
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_COSTES_ADICIONALES}}'] = '';
                }

                if (
                    isset($contract['property']['gc_pet_policy_info']['defaultCosts']) &&
                    $contract['property']['gc_pet_policy_info']['defaultCosts']
                ) {
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_POR_DEFECTO}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_POR_DEFECTO}}'] = '';
                } else {
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_POR_DEFECTO}}'] = '';
                }

                if (
                    isset($contract['property']['gc_pet_policy_info']['conditions']) &&
                    $contract['property']['gc_pet_policy_info']['conditions']
                ) {
                    $text ='';
                    foreach ($contract['property']['gc_pet_policy_info']['conditionsText'] as $description) {
                        $text .= $description[App::getLocale()] . '<br>';
                    }
                    $params['{{CAMPO_CONDICIONES_PARTICULARES_MASCOTAS}}'] .= '<p>'.$text.'</p>';
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_PARTICULARES}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_PARTICULARES}}'] = '';
                } else {
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_PARTICULARES}}'] = '';
                }
                break;
            case GcPetPolicy::Unknow:
                $params['{{#POLITICA_MASCOTAS_UNKOWN}}'] = '';
                $params['{{/POLITICA_MASCOTAS_UNKOWN}}'] = '';
                unset($remove['{{#POLITICA_MASCOTAS_UNKOWN}}']);
                break;
        }

        return $this->getTemplate(Template::PDF_templates[9], $params, $remove);
    }

    private function getHtmlParte10($contract)
    {
        $remove['{{#SIN_CLAUSULAS_ESPECIALES_SELECCIONADAS}}'] = '';
        $remove['{{#PRELIAISON_SELECCIONADO}}'] = '';
        $remove['{{#AUTO_CHECKIN_SELECCIONADO}}'] = '';
        $remove['{{#LEAD_SELECCIONADO}}'] = '';
        $remove['{{#OPCION_ALTERNATIVA_SELECCIONADA}}'] = '';
        $hasSpecialClauses = false;

        if (isset($contract['property']['gc_special_clauses']) && $contract['property']['gc_special_clauses']['preliaison']) {
            $params['{{#PRELIAISON_SELECCIONADO}}'] = '';
            $params['{{/PRELIAISON_SELECCIONADO}}'] = '';
            unset($remove['{{#PRELIAISON_SELECCIONADO}}']);
            $hasSpecialClauses = true;
        }
        if (isset($contract['property']['gc_special_clauses']) && $contract['property']['gc_special_clauses']['checkin']) {
            $params['{{#AUTO_CHECKIN_SELECCIONADO}}'] = '';
            $params['{{/AUTO_CHECKIN_SELECCIONADO}}'] = '';
            unset($remove['{{#AUTO_CHECKIN_SELECCIONADO}}']);
            $hasSpecialClauses = true;
        }
        if (isset($contract['property']['gc_special_clauses']) && $contract['property']['gc_special_clauses']['lead']) {
            $params['{{#LEAD_SELECCIONADO}}'] = '';
            $params['{{/LEAD_SELECCIONADO}}'] = '';
            unset($remove['{{#LEAD_SELECCIONADO}}']);
            $hasSpecialClauses = true;
        }
        if (isset($contract['property']['gc_special_clauses']) && $contract['property']['gc_special_clauses']['specialClause']) {
            $desc = '';
            if (isset($contract['property']['gc_special_clauses']['description'])) {
                foreach ($contract['property']['gc_special_clauses']['description'] as $description) {
                    $desc .= $description[App::getLocale()] . '<br>';
                }
            }
            $params['{{#OPCION_ALTERNATIVA_SELECCIONADA}}'] = '';
            $params['{{/OPCION_ALTERNATIVA_SELECCIONADA}}'] = '';
            $params['{{TEXTO_OPCION_ALTERNATIVA}}'] = $desc;
            unset($remove['{{#OPCION_ALTERNATIVA_SELECCIONADA}}']);
            $hasSpecialClauses = true;
        }
        if (!$hasSpecialClauses) {
            $params['{{#SIN_CLAUSULAS_ESPECIALES_SELECCIONADAS}}'] = '';
            $params['{{/SIN_CLAUSULAS_ESPECIALES_SELECCIONADAS}}'] = '';
            unset($remove['{{#SIN_CLAUSULAS_ESPECIALES_SELECCIONADAS}}']);
        }
        return $this->getTemplate(Template::PDF_templates[10], $params, $remove);
    }

    private function getNightRestrictionsTable($contract) {
        $year = $contract['year'];
        $nightrestrictions  = $contract['property']['nightrestriction'];
        if (!isset($nightrestrictions) || !isset($nightrestrictions[$year])) {
            return '';
        }
        $html = '<table style="page-break-inside:avoid">';
        $html .= $this->getNightRestrictionsTableHeader();
        foreach ($nightrestrictions[$year] as $range) {
            $html .= $this->getNightRestrictionsTableRow($range);
            if ($range['mode']=='LOW') {
                $this->hasNightRestrictionLow = true;
            }
        }
        $html .= '</table>';
        return $html;
    }

    private function getNightRestrictionsTableRow($nrRange) {
        return '<tr>
                <td>'.$this->getNumberNights($nrRange).'</td>
                <td>'.$this->getChangeOverDay($nrRange).'</td>
                <td>'.$this->getRangeDates($nrRange).'</td>
                </tr>';
    }

    private function getNightRestrictionsTableHeader() {
        return '<tr><th>'.__('Number of nights').'</th><th>'.__('Changeover day').'</th><th>'.__('Range of dates').'</th></tr>';
    }

    private function getNumberNights($nr) {
        $non = str_replace(' ('.$nr['mode'].')','', $nr['night_restriction']);
        return __($non);
    }

    private function getChangeOverDay($nr) {
        if (strtoupper($nr['mode'])=='MAX') {
            return $this->formatDate($nr['fecha_ini'], 'l');
        }
        return __('Flexible');
    }

    private function getRangeDates($nr) {
        $di = $this->formatDate($nr['fecha_ini'], 'l').', '.$this->formatDate($nr['fecha_ini']);
        $df = $this->formatDate($nr['fecha_fin'], 'l').', '.$this->formatDate($nr['fecha_fin']);
        return $di.' - '.$df;
    }

    private function reductionText() {
        $template = $this->getTemplate(Template::PDF_templates[4], null, null);
        $reductionText = substr($template,
            strpos($template, '{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}') +
            strlen('{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}</p>'),
            strpos($template, '{{LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION_RANGES}}') -
            strpos($template, '{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}') -
            strlen('{{LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION_RANGES}}') -1 );
        return str_replace('<p>', '', str_replace('</p>', '', $reductionText));
    }
    private function getHtmlLongBookingConditionsReductionComunications($contract, $reductionText)
    {   ;
        $html = '';
        foreach ($contract['long_booking_conditions']['details'] as $reduction) {
            $date_from = $this->formatDate($reduction['dateRange']['from']);
            $date_to = $this->formatDate($reduction['dateRange']['to']);
            $aux = $reductionText;
            $aux = str_replace('{{PORCENTAJE_DESCUENTO_ESTANCIAS_LARGAS}}', $reduction['reduction_percent'], $aux);
            $aux = str_replace('{{NUMERO_NOCHES_CON_REDUCCION_PRECIO}}', $reduction['nights'], $aux);
            $aux = str_replace('{{DATE_RANGE}}', $date_from.' - '.$date_to, $aux);
            $html .= '<p>'.$aux.'</p>'.$reduction['notes'];
        }

        return $html;
    }

    private function getHtmlRestrictionsPerson($restrictions)
    {
        $params = $remove = [];
        if (!isset($restrictions)) {
            $remove['{{#RESTRICCIONES|PEOPLE}}'] = '';
            $remove['{{#RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            return ['params' => $params, 'remove' => $remove];
        }
        if ($restrictions['restriction'] == 0) {
            $params['{{#RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            $params['{{/RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            $remove['{{#RESTRICCIONES|PEOPLE}}'] = '';
        }
        if ($restrictions['restriction'] == 1) {
            $params['{{#RESTRICCIONES|PEOPLE}}'] = '';
            $params['{{/RESTRICCIONES|PEOPLE}}'] = '';
            $remove['{{#RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            $remove['{{#RESTRICCIONES|CHILDREN_ALLOWANCE}}'] = '';
            if ($restrictions['childrenAllowance'] == 1) {
                $params['{{#RESTRICCIONES|CHILDREN_ALLOWANCE}}'] = '';
                $params['{{/RESTRICCIONES|CHILDREN_ALLOWANCE}}'] = '';
                $params['{{EDAD_MINIMA_ACEPTACION_NINOS}}'] = $restrictions['childrenMinAge'];
                unset($remove['{{#RESTRICCIONES|CHILDREN_ALLOWANCE}}']);
            }
            $params['{{RESTRICCIONES|OTHER_PEOPLE}}'] = '';
            if ($restrictions['others'] == 1) {
                foreach ($restrictions['othersText'] as $restriction) {
                    $params['{{RESTRICCIONES|OTHER_PEOPLE}}'] .= $restriction[app::getLocale()].'<br>';
                }
            }
        }
        return ['params' => $params, 'remove' => $remove];
    }

    private function getHtmlRestrictionsPool($restrictions)
    {
        $params = $remove = [];
        if (!isset($restrictions) || (isset($restrictions) && $restrictions['restrictionOnPool'] == 0)) {
            $remove['{{#RESTRICCIONES|POOL}}'] = '';
            return ['params' => $params, 'remove' => $remove];
        }
        $remove['{{#RESTRICCIONES|POOL}}'] = '';
        if ($restrictions['restrictionOnPool'] == 1) {
            unset($remove['{{#RESTRICCIONES|POOL}}']);
            $params['{{#RESTRICCIONES|POOL}}'] = '';
            $params['{{/RESTRICCIONES|POOL}}'] = '';
        }
        $remove['{{#RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}'] = '';
        if ($restrictions['hasAllSeasons'] == 1) {
             unset($remove['{{#RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}']);
             $params['{{#RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}'] = '';
             $params['{{/RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}'] = '';
        }
        $remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO}}'] = '';
        if ($restrictions['hasAllSeasons'] == 1 && $restrictions['hasBathTime'] == 1) {
            unset($remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO}}']);
            $params['{{#RESTRICCIONES|CON_TEMPORADA_BANO}}'] = '';
            $params['{{/RESTRICCIONES|CON_TEMPORADA_BANO}}'] = '';
            $params['{{DIA_INICIO_TEMPORADA_BANO}}'] = $this->bathSeasonDay($restrictions['bathSeasonFrom']);
            $params['{{MES_INICIO_TEMPORADA_BANO}}'] = $this->bathSeasonMonth($restrictions['bathSeasonFromMonth']);
            $params['{{DIA_FIN_TEMPORADA_BANO}}'] = $this->bathSeasonDay($restrictions['bathSeasonUntil']);
            $params['{{MES_FIN_TEMPORADA_BANO}}'] = $this->bathSeasonMonth($restrictions['bathSeasonUntilMonth']);
        }
        $remove['{{#RESTRICCIONES|CON_PISCINA_SEASONAL}}'] = '';
        if ($restrictions['hasAllSeasons'] == 0 && $restrictions['hasBathTime'] == 1) {
            unset($remove['{{#RESTRICCIONES|CON_PISCINA_SEASONAL}}']);
            $params['{{#RESTRICCIONES|CON_PISCINA_SEASONAL}}'] = '';
            $params['{{/RESTRICCIONES|CON_PISCINA_SEASONAL}}'] = '';
            $params['{{DIA_INICIO_TEMPORADA_PISCINA}}'] = $this->bathSeasonDay($restrictions['bathSeasonFrom']);
            $params['{{MES_INICIO_TEMPORADA_PISCINA}}'] = $this->bathSeasonMonth($restrictions['bathSeasonFromMonth']);
            $params['{{DIA_FIN_TEMPORADA_PISCINA}}'] = $this->bathSeasonDay($restrictions['bathSeasonUntil']);
            $params['{{MES_FIN_TEMPORADA_PISCINA}}'] = $this->bathSeasonMonth($restrictions['bathSeasonUntilMonth']);
        }
        $remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO_SEASONAL}}'] = '';

        $params['{{RESTRICCIONES|OTHER_POOL}}'] = '';
        if ($restrictions['others']) {
            foreach ($restrictions['othersText'] as $restriction) {
                $params['{{RESTRICCIONES|OTHER_POOL}}'] .= $restriction[app::getLocale()].'<br>';
            }
        }

        return ['params' => $params, 'remove' => $remove];
    }

    private function getHtmlRestrictionsEvent($restrictions)
    {
        $params = [];
        $remove['{{#RESTRICCIONES|EVENTS}}'] = '';
        if ($restrictions == 1) {
            $params['{{#RESTRICCIONES|EVENTS}}'] = '';
            $params['{{/RESTRICCIONES|EVENTS}}'] = '';
            unset($remove['{{#RESTRICCIONES|EVENTS}}']);
        }
        return ['params' => $params, 'remove' => $remove];
    }

    private function getShortBookingConditionsTables($contractData) {
        $html = __('RT does not publish online prices for stays under 7 nights');
        if ($contractData['short_booking_conditions'] && isset($contractData['short_booking_conditions'][$contractData['year']])) {
            $html = '';
            foreach ($contractData['short_booking_conditions'][$contractData['year']] as $num => $sbc) {
                $html .= ($num > 0 ? '<p>Sleeps '.$num.'</p>' : '');
                $html .= '<table style="page-break-inside:avoid">';
                $html .= $this->getSBCTableHeader();
                foreach ($sbc as $range) {
                    $html .= $this->getSBCTableRow($range);
                }
                $html .= '</table><br>';
            }
        }
        return $html;
    }

    private function getSBCTableHeader() {
        return '<tr><th>'.__('From').'</th><th>'.__('To').'</th><th>'.__('Price per night').'</th></tr>';
    }

    private function getSBCTableRow($sbcRange) {
        $pp = '--';
        if ($sbcRange['type'] == 'manual' && isset($sbcRange['price_manual'])) {
            $pp = $sbcRange['price_manual'];
        }
        if ($sbcRange['type'] == 'prorrata') {
            $pp = $sbcRange['cost_price'];
        }
        $di = $this->formatDateLong($sbcRange['fecha_ini']);
        $df = $this->formatDateLong($sbcRange['fecha_fin']);
        return '<tr><td>'.$di.'</td><td>'.$df.'</td><td>'.$pp.' €</td></tr>';
    }

    private function getWeekPricesTables($prices_for_year, $has_accommodation_option) {
        $html = '';
        $comisionable = $prices_for_year['com1'];
        $com_value = $prices_for_year['com1_cantidad'];
        foreach ($prices_for_year['prices_for_people'] as $num => $prices) {
            $txt = '';
            if ($has_accommodation_option) {
                $txt = $prices[0]['texto_personas'.(App::isLocale('es')?'_lnges':'')].'';
            }
            $html .= ($txt!=''?'<p>'.$txt.'</p>':($num>0?'<p>'.$num.' '.__('guests').'</p>':''));
            $html .= '<table style="page-break-inside:avoid">';
            $html .= $this->getWeekPricesTableHeader($comisionable);
            foreach ($prices as $price) {
                $html .= $this->getWeekPricesTableRow($price, $comisionable, $com_value);
            }
            $html .= '</table>';
        }
        return $html;
    }

    private function getWeekPricesTableRow($price, $comisionable, $general_com) {
        $price_per_night = round($price['cost_price']/7, 0);
        $com_value = ($price['com1']??($general_com??false));
        $com_value = $com_value?((1-$com_value)*100).'%':'--';
        return '<tr><td>'.$this->formatDateLong($price['fecha_ini']).'</td>
                    <td>'.$this->formatDateLong($price['fecha_fin']).'</td>
                    <td>'.$price['cost_price'].' € ('.$price_per_night.' €/'.__('night').')</td>'.
                    ($comisionable?'<td>'.$com_value.'</td>':'').'</tr>';
    }
    private function getWeekPricesTableHeader($comisionable) {
        $width = 100 / (3 + (int)$comisionable);
        return '<tr><th width="'.$width.'%">'.__('From').'</th>
                    <th width="'.$width.'%">'.__('To').'</th>
                    <th width="'.$width.'%">'.__('Price per week').'</th>'.
                    ($comisionable?'<th width="'.$width.'%">'.__('Applied commission').'</th>':'').'</tr>';
    }

    private function getHtmlMandatoryCosts($contract)
    {
        $html = '<ul>';
        if (isset($contract['mandatory_additional_costs']['mandatoryServices'])) {
            foreach ($contract['mandatory_additional_costs']['mandatoryServices'] as $service) {
                $html .= '<li>' . $service[App::getLocale()] . '</li>';
            }
        }
        if (isset($contract['mandatory_additional_costs']['mandatoryEquipment'])) {
            foreach ($contract['mandatory_additional_costs']['mandatoryEquipment'] as $equipment) {
                $html .= '<li>' . $equipment[App::getLocale()] . '</li>';
            }
        }
        $html .= '</ul>';
        return $html;
    }

    private function getHtmlOptionalCosts($contract)
    {
        $html = '<ul>';
        if (isset($contract['mandatory_additional_costs']['optionalServices'])) {
            foreach ($contract['mandatory_additional_costs']['optionalServices'] as $service) {
                $html .= '<li>' . $service[App::getLocale()] . '</li>';
            }
        }
        if (isset($contract['mandatory_additional_costs']['optionalEquipment'])) {
            foreach ($contract['mandatory_additional_costs']['optionalEquipment'] as $equipment) {
                $html .= '<li>' . $equipment[App::getLocale()] . '</li>';
            }
        }
        $html .= '</ul>';
        return $html;
    }

    private function getConfigPDFData()
    {
        $margins = [
            'margin_left' => 0,
            'margin_right' => 0,
            'margin_top' => 25,
            'margin_bottom' => 30,
            'margin_header' => 5,
            'margin_footer' => 0
        ];
        $importFonts = [
            'muliextrabold' => [
                'R' => 'administrator/components/com_avzpropiedades/assets/fonts/Muli-ExtraBold.ttf',
            ],
            'mulisemibold' => [
                'R' => 'administrator/components/com_avzpropiedades/assets/fonts/Muli-SemiBold_0.ttf',
            ],
            'mulilight' => [
                'R' => 'administrator/components/com_avzpropiedades/assets/fonts/Muli-Light_0.ttf',
            ],
        ];

        return [
            'margins' => $margins,
            'importFonts' => $importFonts,
            'header' => $this->getHeader(),
            'footer' => $this->getFooter()
        ];
    }

    private function getHeader()
    {
        return '<div class="header">
                <img src="' . env('JPATH_ROOT') . env('PDF_HEADER_IMG') . '" width="200px" />
                </div>';
    }
    private function getFooter(){
        return '<div class="footer">
                <div class="footer_pagination">
                    '.__('Page').' {PAGENO} '.__('of').' {nbpg}
                </div>
                <img src="'.env('JPATH_ROOT').env('PDF_FOOTER_IMG').'" />
                </div>';
    }

    private function getHtmlHeader($type) {
        $html = '<html>
            <head>
                <style>
                .inkfree {
                    font-family: "Ink Free" ;
                }
                .muliextrabold {
                    font-family: "Muli ExtraBold";
                }
                body {
                    font-family: mulilight;
                    font-weight: 400;
                    font-size: 11px;
                    line-height: 25px;
                }
                h1 {
                    font-family: mulisemibold;
                    font-weight: 700;
                    font-size: 14px;
                }
                h2 {
                    font-family: muliextrabold;
                    font-weight: 800;
                    font-size: 12px;
                }
                h3 {
                    font-family: mulisemibold;
                    font-weight: 700;
                    font-size: 12px;
                    margin-top: 20px;
                }
                h4, h5 {
                    font-family: mulisemibold;
                    font-weight: 700;
                    font-size: 11px;
                }
                h5 {
                    margin-bottom: 0;
                }
                table {
                    width: 100%;
                    border-spacing: 0;
                    border-left: 0.5px solid black;
                }
                tr {
                    padding: 0;
                }
                th {
                    color: white;
                    background-color: #587b6f;
                    font-weight: bold;
                    text-align: center;
                    line-height: 25px;
                    border: 0.5px solid black;
                    border-left: 0;
                    border-top: 0
                    padding: 0;
                }
                td {
                    text-align: center;
                    line-height: 25px;
                    border: 0.5px solid black;
                    border-left: 0;
                    border-top: 0;
                    padding: 0;
                }
                .center {
                    text-align: center;
                }
                .header {
                    width: 100%;
                    height: 100px;
                    text-align: center;
                }
                .clearfix {
                    clear: both;
                }
                .content {
                    width: 80%;
                    margin: 0 auto;
                }
                hr {
                    margin: 20px 0;
                    color: rgb(216,216,216);
                }
                .section_more_info {
                    color: rgb(242,180,110);
                }
                .orange_line {
                    width: 80%;
                    height: 3px;
                    background: rgb(242,180,110);
                    margin: 20px auto;
                }
                .footer_pagination {
                    text-align: right;
                    padding-right: 20px;
                    font-family: mulisemibold;
                    font-weight: 700;
                    font-size: 12px;
                }';
        if ($type=='draft'){
            $html .= '@page {
                background: url("'.env('JPATH_ROOT').env('PDF_IMGS').'draft_'.App::getLocale().'.png") no-repeat 0 0;
                background-image-resize: 6;
                header: myHeader1;
	            footer: myFooter1;
            }';
        }
        $html .= '</style>
            </head>
            <body>
            <htmlpageheader name="myHeader1" style="display:none">
                '.$this->getHeader().'
            </htmlpageheader>
            <htmlpagefooter name="myFooter1" style="display:none">
                '.$this->getFooter().'
            </htmlpagefooter>
            <div class="content">';
        return $html;
    }

    private function getHtmlFooter() {
        return '</div>
            </body>
            </html>';
    }

    /**********
     * @param $url string
     * @param $header array
     * @param $data array
     * @param $action string
     * @param $implode bool
     *
     * @return string json
     * */
    private function getPDFCurl($data) {
        $url = env('JOOMLA_URL'). env('JOOMLA_PDF_QUERYSTRING');
        $header = [
            "Accept:*/*",
            "Content-Type: application/x-www-form-urlencoded"
        ];

        $curl = curl_init($url);
        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);

        curl_setopt($curl, CURLOPT_POST, true);  // application/x-www-form-urlencoded
        curl_setopt($curl, CURLOPT_POSTFIELDS, http_build_query($data));

        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, false);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);

        $result = curl_exec($curl);
        if (json_decode($result) !==null ){
            $result = json_decode($result);
        }

        if (curl_errno($curl)){
            $error = "CURL ERROR: ".curl_error($curl);
            curl_close($curl);
            return false;
        }
        if (isset($result->error) || isset($result->errors)) {
            $error = "CURL url: ".$url ."<br>".
                "header: ". json_encode($header) ."<br>".
                "params: ". json_encode($data) ."<br>".
                "result: ". json_encode($result);
            return false;
        }

        curl_close($curl);
        return $result;
    }

    private function getFileName($contract, $type) {
        $fileName = '';
        $propertyName = self::getFilterPropertyName($contract['property']['name']);
        switch ($type) {
            case Contract::TYPE_DRAFT:
                $numVersion = self::getNumVersion($contract, $type);
                $fileName = __('Draft').'_'.$numVersion.'-'.__('Specific_Collaboration_Agreements').'-'.$propertyName.'.pdf';
                break;
            case Contract::TYPE_INITIAL:
                $fileName = __('Specific_Collaboration_Agreements').'-'.$propertyName.'.pdf';
                break;
            case Contract::TYPE_RENOVATION:
            case Contract::TYPE_MODIFICATION:
                $fileName = $contract['year'].'_'.__('Specific_Collaboration_Agreements').'-'.$propertyName.'.pdf';
                break;
        }
        return $fileName;
    }

    public static function getNumVersion($contract, $type) {
        $num = ContractHistory::where('property_id', $contract['property']['id'])
            ->where('type', 'like', $type)
            ->whereRaw('year = '. $contract['year']);
        return count($num->get());
    }

    public static function getFilterPropertyName($propertyName) {
        return preg_replace( '/[^A-Za-z0-9()]+/', '_', $propertyName);
    }
}
