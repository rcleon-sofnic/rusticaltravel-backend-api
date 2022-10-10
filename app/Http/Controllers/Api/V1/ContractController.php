<?php
/**
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author Mj SANTOS <mariajose.santos@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContractRequest;
use App\Http\Resources\ContractResource;
use App\Models\Contract;
use App\Models\Iban;
use App\Models\Owner;
use App\Models\PropertiesIcsLink;
use App\Models\Property;
use App\Models\Template;
use Illuminate\Http\JsonResponse;

class ContractController extends Controller
{
    private const LANGUAGE = 'ES';
    /**
     * Display a listing of the resource.
     *
     * @return ContractResource
     */
    public function index()
    {
        //abort_if(Gate::denies('contract_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractResource(Contract::with(['property'])->get());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param ContractRequest $request
     * @return ContractResource
     */
    public function store(ContractRequest $request)
    {
        $contractData = $request->all();
        $contractData['state'] = Contract::STATE_NEW;
        $contractData['status'] = Contract::STATUS_PENDING;
        $contractData = Contract::calculateNewStateStatus($contractData);
        $request->merge($contractData);

        $contract = Contract::create($request->all());

        return (new ContractResource($contract->load('property')));
    }

    /**
     * Display the specified resource.
     *
     * @param Contract $contract
     * @return array
     */
    public function show(Contract $contract)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new ContractResource($contract->load('property'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param ContractRequest $request
     * @param Contract $contract
     * @return ContractResource
     */
    public function update(ContractRequest $request, Contract $contract)
    {
        $contractData = $request->all();
        $contractData = Contract::prepareAndValidateEnteredData($contractData, $contract);
        $request->merge($contractData);

        $contract->update($request->all());

        if ($request->has('property')) {
            $prop = Property::find($request['property']['id'])->load('icsLinks');
            $prop->update($request['property']);

            if (isset($request['property']['iban'])) {
                $iban = Iban::find($request['property']['iban']['id']);
                $iban->update($request['property']['iban']);
            }
            if (isset($request['property']['ics_links'])) {
                $ics_links_old = array_column($prop->icsLinks->toArray(), 'id', 'id');
                foreach ($request['property']['ics_links'] as $ics_link){
                    if (isset($ics_link['id'])) {
                        unset($ics_links_old[$ics_link['id']]);
                        $ics = PropertiesIcsLink::find($ics_link['id']);
                        $ics->update($ics_link);
                    } else {
                        $ics = new PropertiesIcsLink($ics_link);
                        $ics_link['id_propiedad'] = $request['property']['id'];
                        $ics->create($ics_link);
                    }
                }
                foreach ($ics_links_old as $key => $del_ics) {
                    $ics = PropertiesIcsLink::find($del_ics);
                    $ics->delete();
                }
            }
        }
        return (new ContractResource($contract->load('property')));
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param Contract $contract
     * @return JsonResponse
     */
    public function destroy(Contract $contract)
    {
        //abort_if(Gate::denies('contract_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $contract->delete();
        return response()->json(['message' => 'Deleted content'], 200);
    }

    /**
     * Create contract PDF.
     *
     * @param Contract $contract
     * @return JsonResponse
     */
    public function pdf(Contract $contract)
    {
        //abort_if(Gate::denies('contract_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        // generar HTML para pasarlo en el endpoint
        $html = $this->getHtmlHeader();              //FALTA AVERIGUAR DE DONDE SACAR EL IDIOMA
        $html .= $this->getHtmlParte0($contract);    //FALTA AVERIGUAR DE DONDE SALEN ALGUNOS DATOS
        /*
        $html .= $this->getHtmlParte1($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte2($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte3($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte4($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte5($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte5($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte5($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte5($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte5($contract);    //FALTA PROBAR CON DATOS!!!!
        $html .= $this->getHtmlParte5($contract);    //FALTA PROBAR CON DATOS!!!!
        */
        $html .= $this->getHtmlFooter();
        //echo $html; die;

        if (env('SEND_PDF_CONFIG')) {
            $data = $this->getConfigPDFData();
        }
        $data['html'] = $html;
        $data['filename'] = 'contract_'.$contract->id.'_'.$contract->year.'_'.date("Ymd").'.pdf';

        $result = $this->getPDFCurl($data);
        if (!$result) {
            return response()->json(['message' => 'ERROR'], 200);
        }
        if (env('APP_ENV')=='local') {
            if (is_writable(public_path() . '/')) {
                file_put_contents(public_path() . '/' . $data['filename'], $result);
            }
        }
        return response()->json(['data' => ['pdf' => base64_encode($result)]], 200);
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
        $header = '<div class="header">
            <img src="'.env('JPATH_ROOT').env('PDF_HEADER_IMG').'" width="200px" />
            </div>';
        $footer = '<div class="footer">
            <img src="'.env('JPATH_ROOT').env('PDF_FOOTER_IMG').'" />
            </div>';

        return [
            'margins' => $margins,
            'importFonts' => $importFonts,
            'header' => $header,
            'footer' => $footer
        ];

    }

    private function t($texto) {
        return $texto;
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
        if ($this->inSpanish()) {
            $html = $template->cuerpo_lnges; //ES
        }

        if (isset($params)) {
            foreach ($params as $key => $value) {
                $html = str_replace($key, $value, $html);
            }
        }
        if (isset($templs)) {
            foreach ($templs as $i => $key) {
                $key_fin = str_replace('#', '/', $key);
                $s1 = explode($key, $html);
                $s2 = explode($key_fin, $s1[1]);
                unset($s2[0]);
                $html = implode(" ", array_merge([$s1[0]], [$s2[1]]));
            }
        }

        return $html;
    }

    private function getHtmlParte0($contract)
    {
        $propertyGcColaborator = $this->t($contract->property->gc_colaborator);
        //#TODO: así se saca el propietario?
        $rol_contract = Owner::find($contract->property->propietario_id);

        //#TODO: cómo se saca el gestor autorizado?
        if (strtolower($contract->property->gc_colaborator) == 'gestor autorizado') {
            $rol_contract = Owner::find($contract->property->propietario_id);
        }
        if ($contract->property->gc_entity == 'particular') {
            //#TODO qué hacer aquí? poner TIPO_ID_DOCUMENT = NIF ? y si es extrangero? De donde se saca esta info?
        }
        if ($contract->property->gc_entity == 'empresa') {
            //#TODO qué hacer aquí? poner TIPO_ID_DOCUMENT = CIF ? y si es extrangero? De donde se saca esta info?
        }
        $numeroRegistroTurismo = $this->t('en trámite');
        if ($contract->property->gc_tourism_record_status == 1) {
            $numeroRegistroTurismo = $this->t('número').$contract->property->gc_tourism_record;
        }

        $params['{{PROPERTY_NAME}}'] = $contract->property->name;
        $params['{{ROL_CONTRACT_NAME}}'] = $rol_contract->name;
        $params['{{TIPO_ID_DOCUMENT}}'] = 'TIPO_ID_DOCUMENT PENDIENTE';
        $params['{{NUMERO_ID_DOCUMENT}}'] = 'NUMERO_ID_DOCUMENT PENDIENTE';
        $params['{{PROPERTY_GC_COLABORATOR}}'] = $propertyGcColaborator;
        $params['{{NUMERO_REGISTRO_TURISMO}}'] = $numeroRegistroTurismo;
        $params['{{PROPERTY_ADDRESS_GPS_COORDINATES}}'] = $contract->property->gps_notes;
        return $this->getTemplate(Template::PDF_templates[0], $params);
    }

    private function getHtmlParte1($contract)
    {
        if ($contract->property->gc_availavility_communication==1) { //gestor de propietarios
            $params['{{#COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}'] = '';
            $params['{{/COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}'] = '';

            $remove[] = '{{#COMUNICACION_ELEGIDA|MANUAL}}';
            $remove[] = '{{#COMUNICACION_ELEGIDA|SINCRONIZACION}}';
        }
        if ($contract->property->gc_availavility_communication==2) { //sincronizacion-ical
            $params['{{#COMUNICACION_ELEGIDA|SINCRONIZACION}}'] = '';
            $params['{{/COMUNICACION_ELEGIDA|SINCRONIZACION}}'] = '';

            $remove[] = '{{#COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}';
            $remove[] = '{{#COMUNICACION_ELEGIDA|MANUAL}}';
        }
        if ($contract->property->gc_availavility_communication==3) { //manual-email
            $params['{{#COMUNICACION_ELEGIDA|MANUAL}}'] = '';
            $params['{{/COMUNICACION_ELEGIDA|MANUAL}}'] = '';

            $remove[] = '{{#COMUNICACION_ELEGIDA|GESTOR_PROPIETARIOS}}';
            $remove[] = '{{#COMUNICACION_ELEGIDA|SINCRONIZACION}}';
        }
        return $this->getTemplate(Template::PDF_templates[1], $params, $remove);
    }

    /*[
        {
            collaborationType: "JUST_SELL",    => "JUST SELL" | "REPORT & SELL" | "HOLD FIRST"
            dates: {to: '29/09/2022', from: '28/09/2022'},
            expiration: "01/09/2022",
            id: 28,
            type: "DATES"    => "DATES" | "EXCEPTION"
        }
    ]*/
    private function getHtmlParte2($contract)
    {
        $colTypes  = ['HOLD_FIRST',  'REPORT_AND_SELL',  'JUST_SELL'];
        foreach ($contract->collaboration_type as $ct) {
            $remove['{{#MODALIDAD_ELEGIDA|'.$ct->collaborationType.'}}'] = '';
            $remove['{{#FECHA_CADUCIDAD_INFORMADA|'.$ct->collaborationType.'}}'] = '';
            if (array_search($ct->collaborationType, $colTypes)) {
                $params['{{FECHAS_MODALIDAD|'.$ct->collaborationType.'}}'][] = ($this->inSpanish() ? ' Del ' : ' From ') .$ct->dates->from .($this->inSpanish() ? ' al ' : ' to '). $ct->dates->to;
                unset($remove['{{#MODALIDAD_ELEGIDA|'.$ct->collaborationType.'}}']); // si se rellena no hay que quitar el bloque entero, solo las etiquetas
                $params['{{#MODALIDAD_ELEGIDA|'.$ct->collaborationType.'}}'] = '';
                $params['{{/MODALIDAD_ELEGIDA|'.$ct->collaborationType.'}}'] = '';

                if ($ct->expiration) {
                    $params['{{FECHA_CADUCIDAD_MODALIDAD|'.$ct->collaborationType.'}}'][] = $ct->expiration;
                    unset($remove['{{#FECHA_CADUCIDAD_INFORMADA|'.$ct->collaborationType.'}}']); // si se rellena no hay que quitar el bloque entero, solo las etiquetas
                    $params['{{#FECHA_CADUCIDAD_INFORMADA|'.$ct->collaborationType.'}}'] = '';
                    $params['{{/FECHA_CADUCIDAD_INFORMADA|'.$ct->collaborationType.'}}'] = '';
                }
            }
        }
        return $this->getTemplate(Template::PDF_templates[2], $params, $remove);
    }

    private function getHtmlParte3($contract)
    {
        $params['{{TABLA_NIGHT_RESTRICTIONS}}'] = $this->getNightRestrictionsTable($contract);
        $result_persons = $this->getHtmlRestrictionsPerson($contract->property->gc_restrictions_on_persons);
        $result_pool = $this->getHtmlRestrictionsPool($contract->property->gc_restrictions_on_pool);
        $result_event = $this->getHtmlRestrictionsEvent($contract->property->gc_restrictions_on_events);
        $params = array_merge($result_persons['params'], $result_pool['params'], $result_event['params']);
        $remove = array_merge($result_persons['remove'], $result_pool['remove'], $result_event['remove']);
        return $this->getTemplate(Template::PDF_templates[3], $params, $remove);
    }

    private function getHtmlParte4($contract)
    {
        $year = $contract->year;
        $description_field = 'descripcion'.($this->inSpanish() ? '_lnges' : '');
        $acommodation_options_field = 'acommodation_options'.($this->inSpanish() ? '_lnges' : '');

        $params['{{WEEK_PRICES_TABLES}}'] = $this->getWeekPricesTables($contract->property->price->$year);
        if ($contract->property->price->$year->com1) {
            $params['{{#PRECIOS_COMISIONABLES}}'] = '';
            $params['{{/PRECIOS_COMISIONABLES}}'] = '';
            $remove['{{#PRECIOS_NO_COMISIONABLES}}'] = '';
        } else {
            $params['{{#PRECIOS_NO_COMISIONABLES}}'] = '';
            $params['{{/PRECIOS_NO_COMISIONABLES}}'] = '';
            $remove['{{#PRECIOS_COMISIONABLES}}'] = '';
        }
        $params['{{PRICE_YEAR_DESCRIPTION}}'] = $contract->property->price->$year->$description_field;

        $params['{{ACCOMMODATION_OPTIONS}}'] = $contract->$acommodation_options_field;
        if ($contract->$acommodation_options_field) {
            $remove['{{#ACCOMMODATION_OPTIONS_NO_INFORMADO}}'] = '';
        } else {
            $params['{{#ACCOMMODATION_OPTIONS_NO_INFORMADO}}'] = '';
            $params['{{/ACCOMMODATION_OPTIONS_NO_INFORMADO}}'] = '';
        }

        $remove['{{#SHORT_BOOKINGS_COMUNICATION}}'] = '';
        if ($this->hasNightRestrictionLow($contract)) {
            $params['{{#SHORT_BOOKINGS_COMUNICATION}}'] = '';
            $params['{{/SHORT_BOOKINGS_COMUNICATION}}'] = '';
            unset($remove['{{#SHORT_BOOKINGS_COMUNICATION}}']);
        }

        $params['{{NIGHT_PRICES_TABLES}}'] = $this->getShortBookingConditionsTables($contract);

        if ($contract->long_booking_conditions->reduction) {
            $params['{{NUMERO_NOCHES_CON_REDUCCION_PRECIO}}'] = $contract->long_booking_conditions->nights;
            $params['{{PORCENTAJE_DESCUENTO_ESTANCIAS_LARGAS}}'] = $contract->long_booking_conditions->reduction_percent;

            $params['{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION'] = '';
            $params['{{/LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}'] = '';
            $remove['{{#LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}'] = '';
            $params['{{LONG_BOOKING_CONDITIONS_REDUCTION_DATES'] = $contract->long_booking_conditions->dates;
        } else {
            $params['{{#LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}'] = '';
            $params['{{/LONG_BOOKING_CONDITIONS_NO_REDUCTION_COMUNICATION}}'] = '';
            $remove['{{#LONG_BOOKING_CONDITIONS_REDUCTION_COMUNICATION}}'] = '';
        }

        if ($this->hasCustomerAdditionalCosts($contract)) {
            $params['{{CUSTOMER_ADITIONAL_COSTS}}'] = $this->getHtmlAditionalCosts($contract);
            $remove['{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
        } else {
            $params['{{CUSTOMER_ADITIONAL_COSTS}}'] = '';
            $params['{{#CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
            $params['{{/CUSTOMER_NO_ADITIONAL_COSTS_COMUNICATION}}'] = '';
        }

        return $this->getTemplate(Template::PDF_templates[4], $params, $remove);
    }

    private function getHtmlParte5($contract)
    {
        if (is_numeric($contract->property->security_deposit)){
            $params['{{DEPOSIT_VALUE}}'] = $contract->property->security_deposit;
            $params['{{#SECURITY_DEPOSIT}}'] = '';
            $params['{{/SECURITY_DEPOSIT}}'] = '';
            $remove['{{#NO_SECURITY_DEPOSIT}}'] = '';

            if ($contract->property->security_deposit_managed_by_rustical == 1) {
                $params['{{#DEPOSIT_ADMINISTERED_RUSTICAL_TRAVEL}}'] = '';
                $params['{{/DEPOSIT_ADMINISTERED_RUSTICAL_TRAVEL}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER}}'] = '';
            } else {
                $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER}}'] = '';
                $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER}}'] = '';
                $remove['{{#DEPOSIT_ADMINISTERED_RUSTICAL_TRAVEL}}'] = '';
                switch ($contract->property->security_deposit_cash) {
                    case 'CASH_ARRIVAL':
                        $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                        $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                        $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                        $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';
                        break;
                    case 'CARD_SWIPE':
                        $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                        $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                        $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                        $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';
                        break;
                    case 'BANK_TRANSFER':
                        $params['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';
                        $params['{{/DEPOSIT_ADMINISTERED_PROPERTY_OWNER_BANK_TRANSFER}}'] = '';
                        $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CARD_SWIPE}}'] = '';
                        $remove['{{#DEPOSIT_ADMINISTERED_PROPERTY_OWNER_CASH_ARRIVAL}}'] = '';
                        break;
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

        if (is_numeric($contract->property->anticipo_cantidad)) {
            $params['{{PORCENTAJE_PAGO_ANTICIPO}}'] = $contract->property->anticipo_cantidad;
            $params['{{#PAGO_PROPIETARIO_CON_ANTICIPO}}'] = '';
            $params['{{/PAGO_PROPIETARIO_CON_ANTICIPO}}'] = '';
            unset($remove['{{#PAGO_PROPIETARIO_CON_ANTICIPO}}']);
        }
        if (is_numeric($contract->property->dias_de_pago)) {
            $params['{{FECHA_PAGO_ANTICIPO_NUMERO_DIAS}}'] = $contract->property->dias_de_pago;
            $params['{{#FECHA_PAGO_ANTICIPADA_INFORMADA}}'] = '';
            $params['{{/FECHA_PAGO_ANTICIPADA_INFORMADA}}'] = '';
            $remove['{{#FECHA_PAGO_ANTICIPADA_NO_INFORMADA}}'];
        } else {
            $params['{{#FECHA_PAGO_ANTICIPADA_NO_INFORMADA}}'] = '';
            $params['{{/FECHA_PAGO_ANTICIPADA_NO_INFORMADA}}'] = '';
            $remove['{{#FECHA_PAGO_ANTICIPADA_INFORMADA}}'] = '';
        }
        if (is_numeric($contract->property->iban_id)) {
            $params['{{NUMERO_CUENTA_BANCARIA_PROPIETARIO}}'] = $contract->property->iban->iban;
            $params['{{TITULAR_CUENTA_BANCARIA_PROPIETARIO}}'] = $contract->property->iban->titular;
            $params['{{#CUENTA_BANCARIA_PROPIETARIO_INFORMADA}}'] = '';
            $params['{{/CUENTA_BANCARIA_PROPIETARIO_INFORMADA}}'] = '';
            $remove['{{#CUENTA_BANCARIA_PROPIETARIO_NO_INFORMADA}}'];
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
        switch ($contract->property->gc_cancellation_policy_owner_type) {  //Very_Restrictive|Restrictive|Normal|Special
            case '1':
                $params['{{#POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}'] = '';
                $params['{{/POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}'] = '';
                unset($remove['{{#POLITICA_CANCELACIONES_MUY_RESTRICTIVA}}']);
                break;
            case '2':
                $params['{{#POLITICA_CANCELACIONES_RESTRICTIVA}}'] = '';
                $params['{{/POLITICA_CANCELACIONES_RESTRICTIVA}}'] = '';
                unset($remove['{{#POLITICA_CANCELACIONES_RESTRICTIVA}}']);
                break;
            case '3':
                $params['{{#POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}'] = '';
                $params['{{/POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}'] = '';
                unset($remove['{{#POLITICA_CANCELACIONES_POCO_RESTRICTIVA}}']);
                break;
            case '4':
                foreach($contract->property->gc_cancellation_policy_owner_special as $owner_special) {
                    $special = ($this->inSpanish() ? $owner_special->es : $owner_special->en);
                    $params['{{POLITICA_CANCELACIONES_PERSONALIZADA}}'] .= '<p>'.$special.'</p>';
                }
                break;
        }

        return $this->getTemplate(Template::PDF_templates[7], $params, $remove);
    }

    /* gc_check_in_out: {
          "checkin-checkout": {
            "checkin-from": "12h",
            "checkin-to": "14h",
            "flex-checkin": 1,
            "cost-late-checkin": 1,
            "cost-late-checkin-frases": [
              {
                "en" : "frase EN 1",
                "es": "frase ES 1"
              },
                    {
                "en" : "frase EN 2",
                "es": "frase ES 2"
              },
            ],
            "others_text" : [
                    {
                        en: "texto ingles",
                        es: "texto español"
                    },
                    {
                        en: "texto ingles",
                        es: "texto español"
                    }
                ]
          }
        }
     * */
    private function getHtmlParte8($contract)
    {
        $params['{{#HORA_INICIO_CHECK_IN}}'] = $contract->property->gc_check_in_out->checkin-checkout->checkin-from;
        $params['{{#HORA_FIN_CHECK_IN}}'] = $contract->property->gc_check_in_out->checkin-checkout->checkin-to;
        $params['{{HORA_CHECK_OUT}}'] = $contract->property->gc_check_in_out->checkin-checkout->checkin-to;
        $params['{{COSTE_LATE_CHECK_IN}}'] = '';
        $params['{{INFO_ADICIONAL_CHECK_IN_OUT}}'] = '';
        $remove['{{#FLEXIBLE_CHECK_IN_TIME}}'] = '';

        if ($contract->property->gc_check_in_out->checkin-checkout->flex-checkin) {
            $params['{{#FLEXIBLE_CHECK_IN_TIME}}'] = '';
            $params['{{/FLEXIBLE_CHECK_IN_TIME}}'] = '';
            unset($remove['{{#FLEXIBLE_CHECK_IN_TIME}}']);
        }
        if ($contract->property->gc_check_in_out->checkin-checkout->cost-late-checkin) {
            foreach($contract->property->gc_check_in_out->checkin-checkout->cost-late-checkin-frases as $frases) {
                $costs = ($this->inSpanish() ? $frases->es : $frases->en);
                $params['{{FLEXIBLE_CHECK_IN_TIME}}'] .= '<p>'.$costs.'</p>';
            }
        }
        foreach($contract->property->gc_check_in_out->checkin-checkout->others_text as $frases) {
            $other = ($this->inSpanish() ? $frases->es : $frases->en);
            $params['{{INFO_ADICIONAL_CHECK_IN_OUT}}'] .= '<p>'.$other.'</p>';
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

        switch ($contract->property->gc_pet_policy) {  // 0 => NO acepta mascotas    1 => Si acepta mascotas       2 => Unknow
            case 0:
                $params['{{#POLITICA_MASCOTAS_NO_ACEPTADAS}}'] = '';
                $params['{{/POLITICA_MASCOTAS_NO_ACEPTADAS}}'] = '';
                unset($remove['{{#POLITICA_MASCOTAS_NO_ACEPTADAS}}']);
                break;
            case 1:
                $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS}}'] = '';
                $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS}}'] = '';
                unset($remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS}}']);
            /* "gc_pet_policy_info": {
             *      "additional_costs": [0|1],
             *      "additional_costs_text": {
             *          "en": "text",
             *          "es": "text",
             *      },
             *      "default_conditions": [0|1],
             *      "especial_conditions": [0|1],
             *      "especial_conditions_text": {
             *          "en": "text",
             *          "es": "text",
             *      }
             * }
             * */
                if ($contract->property->gc_pet_policy_info->additional_costs) {
                    $lang = ($this->inSpanish()?'es':'en');
                    $text = $contract->property->gc_pet_policy_info->additional_costs_text->$lang;
                    $params['{{CAMPO_COSTES_ADICIONALES_MASCOTAS}}'] .= '<p>'.$text.'</p>';
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_COSTES_ADICIONALES}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_CON_COSTES_ADICIONALES}}'] = '';
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_SIN_COSTES_ADICIONALES}}'] = '';
                } else {
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_SIN_COSTES_ADICIONALES}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_SIN_COSTES_ADICIONALES}}'] = '';
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_COSTES_ADICIONALES}}'] = '';
                }

                if ($contract->property->gc_pet_policy_info->default_conditions) {
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_POR_DEFECTO}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_POR_DEFECTO}}'] = '';
                } else {
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_POR_DEFECTO}}'] = '';
                }

                if ($contract->property->gc_pet_policy_info->especial_conditions) {
                    $lang = ($this->inSpanish()?'es':'en');
                    $text = $contract->property->gc_pet_policy_info->especial_conditions_text->$lang;
                    $params['{{CAMPO_CONDICIONES_PARTICULARES_MASCOTAS}}'] .= '<p>'.$text.'</p>';
                    $params['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_PARTICULARES}}'] = '';
                    $params['{{/POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_PARTICULARES}}'] = '';
                } else {
                    $remove['{{#POLITICA_MASCOTAS_SI_ACEPTADAS_CON_CONDICIONES_PARTICULARES}}'] = '';
                }
                break;
            case 2:
                $params['{{#POLITICA_MASCOTAS_UNKOWN}}'] = '';
                $params['{{/POLITICA_MASCOTAS_UNKOWN}}'] = '';
                unset($remove['{{#POLITICA_MASCOTAS_UNKOWN}}']);
                break;
        }

        return $this->getTemplate(Template::PDF_templates[9], $params, $remove);
    }

    private function getHtmlParte10($contract)
    {
        $params['{{OPCION_ALTERNATIVA_SELECCIONADA}}'] = '';
        $remove['{{#SIN_CLAUSULAS_ESPECIALES_SELECCIONADAS}}'] = '';
        $remove['{{#PRELIAISON_SELECCIONADO}}'] = '';
        $remove['{{#AUTO_CHECKIN_SELECCIONADO}}'] = '';
        $remove['{{#LEAD_SELECCIONADO}}'] = '';
        $hasSpecialClauses = false;
        /* "gc_special_clauses": {
                "auto_checkin": [0|1],
                "preliaision": [0|1],
                "lead": [0|1],
                "special_clause": [0|1],
                "special_clause_text": {
                    "en": "text",
                    "es": "text"
                },
            }
         * */
        if ($contract->property->gc_special_clauses->preliaision) {
            $params['{{#PRELIAISON_SELECCIONADO}}'] = '';
            $params['{{/PRELIAISON_SELECCIONADO}}'] = '';
            unset($remove['{{#PRELIAISON_SELECCIONADO}}']);
            $hasSpecialClauses = true;
        }
        if ($contract->property->gc_special_clauses->auto_checkin) {
            $params['{{#AUTO_CHECKIN_SELECCIONADO}}'] = '';
            $params['{{/AUTO_CHECKIN_SELECCIONADO}}'] = '';
            unset($remove['{{#AUTO_CHECKIN_SELECCIONADO}}']);
            $hasSpecialClauses = true;
        }
        if ($contract->property->gc_special_clauses->lead) {
            $params['{{#LEAD_SELECCIONADO}}'] = '';
            $params['{{/LEAD_SELECCIONADO}}'] = '';
            unset($remove['{{#LEAD_SELECCIONADO}}']);
            $hasSpecialClauses = true;
        }
        if ($contract->property->gc_special_clauses->special_clause) {
            $lang = $this->inSpanish()?'es':'en';
            $params['{{OPCION_ALTERNATIVA_SELECCIONADA}}'] = $contract->property->gc_special_clauses->special_clause_text->$lang;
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
        $year = $contract->year;
        $html = '<table>';
        $html .= $this->getNightRestrictionsTableHeader();
        foreach ($contract->nightrestriction->$year as $range) {
            $html .= $this->getNightRestrictionsTableRow($range);
        }
        $html .= '</table>';
        return $html;
    }
    private function getNightRestrictionsTableRow($nrRange) {
        return '<tr><td>'.$nrRange->night_restriction.'</td><td>Changeover day</td><td>'.$nrRange->fecha_ini.' - '.$nrRange->fecha_fin.'</td></tr>';
    }
    private function getNightRestrictionsTableHeader() {
        return '<tr><td>Number of nights</td><td>Changeover day</td><td>Range of dates</td></tr>';
    }

    /*{
        "restriction": [0/1],
        "children_allowance": [0/1],
        "children_allowance_min_age": [int],
        "others": [0/1],
        "others_text" : [
            {
                en: "texto ingles",
                es: "texto español"
            },
            {
                en: "texto ingles",
                es: "texto español"
            }
        ]
    }*/
    private function getHtmlRestrictionsPerson($restrictions)
    {
        if ($restrictions->restriction == 0) {
            $params['{{#RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            $params['{{/RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            $remove['{{#RESTRICCIONES|PEOPLE}}'] = '';
        }
        if ($restrictions->restriction == 1) {
            $params['{{#RESTRICCIONES|PEOPLE}}'] = '';
            $params['{{/RESTRICCIONES|PEOPLE}}'] = '';
            $remove['{{#RESTRICCIONES|PEOPLE|NO_APLICAN}}'] = '';
            $remove['{{#RESTRICCIONES|CHILDREN_ALLOWANCE}}'] = '';
            if ($restrictions->children_allowance = 1) {
                $params['{{#RESTRICCIONES|CHILDREN_ALLOWANCE}}'] = '';
                $params['{{/RESTRICCIONES|CHILDREN_ALLOWANCE}}'] = '';
                $params['{{EDAD_MINIMA_ACEPTACION_NINOS}}'] = $restrictions->children_allowance_min_age;
                unset($remove['{{#RESTRICCIONES|CHILDREN_ALLOWANCE}}']);
            }
            if ($restrictions->others = 1) {
                foreach ($restrictions->others_text as $other) {
                    $params['{{RESTRICCIONES|OTHER_PEOPLE}}'] .= ($this->inSpanish() ? $other->es : $other->en);
                }
            }
        }
        return [$params, $remove];
    }

    /*{
        "pool": [0/1],
        "all_seasons": [0/1],
        "all_seasons_recommended_dates": [0/1],
        "all_seasons_recommended_dates_ini_day": "texto",
        "all_seasons_recommended_dates_ini_month": "texto",
        "all_seasons_recommended_dates_end_day": "texto",
        "all_seasons_recommended_dates_end_month": "texto",
        "open_dates": [0/1],
        "open_dates_ini_day": "texto",
        "open_dates_ini_month": "texto",
        "open_dates_end_day": "texto",
        "open_dates_end_month": "texto",
        "open_recommended_dates": [0/1],
        "open_recommended_dates_ini_day": "texto",
        "open_recommended_dates_ini_month": "texto",
        "open_recommended_dates_end_day": "texto",
        "open_recommended_dates_end_month": "texto",
        "others_text" :
            {
                en: "texto ingles",
                es: "texto español"
            }
        }
    }*/
    private function getHtmlRestrictionsPool($restrictions)
    {
        $remove['{{#RESTRICCIONES|POOL}}'] = '';
        if ($restrictions->pool == 1) {
            unset($remove['{{#RESTRICCIONES|POOL}}']);
            $params['{{#RESTRICCIONES|POOL}}'] = '';
            $params['{{/RESTRICCIONES|POOL}}'] = '';
        }
        $remove['{{#RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}'] = '';
        $remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO}}'] = '';
        if ($restrictions->all_seasons == 1) {
            $params['{{#RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}'] = '';
            $params['{{/RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}'] = '';
            unset($remove['{{#RESTRICCIONES|CON_PISCINA_ALL_SEASONS}}']);

            if ($restrictions->all_seasons_recommended_dates == 1) {
                unset($remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO}}']);
                $params['{{DIA_INICIO_TEMPORADA_BANO'] = $restrictions->all_seasons_recommended_dates_ini_day;
                $params['{{MES_INICIO_TEMPORADA_BANO'] = $restrictions->all_seasons_recommended_dates_ini_month;
                $params['{{DIA_FIN_TEMPORADA_BANO'] = $restrictions->all_seasons_recommended_dates_end_day;
                $params['{{MES_FIN_TEMPORADA_BANO'] = $restrictions->all_seasons_recommended_dates_end_month;
            }
        }

        $remove['{{#RESTRICCIONES|CON_PISCINA_SEASONAL}}'] = '';
        $remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO_SEASONAL}}'] = '';
        if ($restrictions->open_dates == 1) {
            $params['{{#RESTRICCIONES|CON_PISCINA_SEASONAL}}'] = '';
            $params['{{/RESTRICCIONES|CON_PISCINA_SEASONAL}}'] = '';
            unset($remove['{{#RESTRICCIONES|CON_PISCINA_SEASONAL}}']);
            $params['{{DIA_INICIO_TEMPORADA_PISCINA}}'] = $restrictions->open_dates_ini_day;
            $params['{{MES_INICIO_TEMPORADA_PISCINA}}'] = $restrictions->open_dates_ini_month;
            $params['{{DIA_FIN_TEMPORADA_PISCINA}}'] = $restrictions->open_dates_end_day;
            $params[ '{{MES_FIN_TEMPORADA_PISCINA}}'] = $restrictions->open_dates_end_month;

            if ($restrictions->open_recommended_dates == 1) {
                unset($remove['{{#RESTRICCIONES|CON_TEMPORADA_BANO_SEASONAL}}']);
                $params['{{DIA_INICIO_TEMPORADA_BANO'] = $restrictions->open_recommended_dates_ini_day;
                $params['{{MES_INICIO_TEMPORADA_BANO'] = $restrictions->open_recommended_dates_ini_month;
                $params['{{DIA_FIN_TEMPORADA_BANO'] = $restrictions->open_recommended_dates_end_day;
                $params['{{MES_FIN_TEMPORADA_BANO'] = $restrictions->open_recommended_dates_end_month;
            }
        }

        if ($restrictions->others_text) {
            $params['{{RESTRICCIONES|OTHER_POOL}}'] .= ($this->inSpanish() ? $restrictions->others_text->es : $restrictions->others_text->en);
        }

        return [$params, $remove];
    }

    private function getHtmlRestrictionsEvent($restrictions)
    {
        $remove['{{#RESTRICCIONES|EVENTS}}'] = '';
        if ($restrictions == 1) {
            $params['{{#RESTRICCIONES|EVENTS}}'] = '';
            $params['{{/RESTRICCIONES|EVENTS}}'] = '';
            unset($remove['{{#RESTRICCIONES|EVENTS}}']);
        }
        return [$params, $remove];
    }

    private function inSpanish() {
        return self::LANGUAGE == 'ES';
    }

    private function hasNightRestrictionLow($contract) {
        $year = $contract->year;
        foreach ($contract->property->nightrestriction->$year as $nightresctirction) {
            if ($nightresctirction->mode == 'LOW') {
                return true;
            }
        }
        return false;
    }

    private function hasCustomerAdditionalCosts($contract) {
        return $contract->mandatory_additional_costs->additonal_costs;
    }

    private function getShortBookingConditionsTables($contract) {
        $year = $contract->year;
        foreach ($contract->short_booking_conditions->$year as $num => $sbc) {
            $html = '<p>Sleeps '.$num.'</p>';
            $html .= '<table>';
            $html .= $this->getSBCTableHeader();
            foreach ($sbc as $range) {
                $html .= $this->getSBCTableRow($range);
            }
            $html .= '</table>';
        }
        return $html;
    }

    private function getSBCTableRow($sbcRange) {
        return '<tr><td>'.$sbcRange->dates.'</td><td>'.$sbcRange->price_penalty.'</td></tr>';
    }
    private function getSBCTableHeader() {
        return '<tr><td>From - To</td><td>Price_per_night</td></tr>';
    }

    private function getWeekPricesTables($prices_for_year) {
        $html = '';
        $comisionable = $prices_for_year->com1;
        foreach ($prices_for_year->prices_for_people as $num => $prices) {
            $html .= '<p>'.$num.'guests</p>';
            $html .= '<table>';
            $html .= $this->getWeekPricesTablesHeader($comisionable);
            foreach ($prices as $price) {
                $html .= $this->getWeekPricesTablesRow($price, $comisionable);
            }
            $html .= '</table>';
        }
        return $html;
    }

    private function getWeekPricesTablesRow($price, $comisionable) {
        $price_per_day = $price->sell_price/7;
        return '<tr><td>'.$price->fecha_ini.'</td><td>'.$price->fecha_fin.'</td><td>'.$price->sell_price.' € ('.$price_per_day.' €/day)</td>'.($comisionable?'<td>'.$price->margin.'</td>':'').'</tr>';
    }
    private function getWeekPricesTablesHeader($comisionable) {
        return '<tr><td>From</td><td>To</td><td>Price per week</td>'.($comisionable?'<td>Applied commission</td>':'').'</tr>';
    }

    /*
     * "mandatory_additional_costs" : {
     *      "additonal_costs": [0|1];
     *      "mandatory_costs": {
     *          "services": [
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              },
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              }
     *          ],
     *          "equipment": [
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              },
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              }
     *          ]
     *      },
     *      "optional_costs": {
     *          "services": [
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              },
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              }
     *          ],
     *          "equipment": [
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              },
     *              {
     *                  "en": "texto",
     *                  "es": "texto"
     *              }
     *          ]
     *      }
     * }
     */
    private function getHtmlAditionalCosts($contract)
    {
        $html = '';
        $lang = ($this->inSpanish()?'es':'en');
        foreach ($contract->mandatory_additional_costs->mandatory_costs->services as $service) {
            $html .= '<p>'.$service->$lang.'</p>';
        }
        foreach ($contract->mandatory_additional_costs->mandatory_costs->equipment as $equipment) {
            $html .= '<p>'.$equipment->$lang.'</p>';
        }
        foreach ($contract->mandatory_additional_costs->optional_costs->services as $service) {
            $html .= '<p>'.$service->$lang.'</p>';
        }
        foreach ($contract->mandatory_additional_costs->optional_costs->equipment as $equipment) {
            $html .= '<p>'.$equipment->$lang.'</p>';
        }
        return $html;
    }

    private function getHtmlHeader() {
        return '<html>
        <head>
            <style>
            .inkfree {
            font-family: "Ink Free" ;
            }
            .muliextrabold {
            font-family: "Muli ExtraBold";
            }
            body {
            margin: 0;
            padding: 0;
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
            }
            h4, h5 {
            font-family: mulisemibold;
              font-weight: 700;
              font-size: 11px;
            }
            </style>
        </head>
        <body>';
    }

    private function getHtmlFooter() {
        return '</body>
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

}
