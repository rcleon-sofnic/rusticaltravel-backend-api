<?php
/*
 * @category RusticalTravel
 * @package RusticalTravel/__MODULE__
 * @author [Name] [LASTNAME] <[email]@ebolution.com>
 * @copyright 2022 Rustical Travel
 * @license https://www.rusticaltravel.com/ Proprietary
 */

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Classes\GcEntity;
use App\Exceptions\ApplicationException;
use App\Http\Resources\ContractResource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Connection ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * Class Contract
 *
 * @property int $id
 * @property int $property_id
 * @property int $year
 * @property string $state
 * @property string $status
 * @property Carbon $created_at
 * @property Carbon $updated_at
 * @property string $collaboration_type
 * @property string|null $contract_file_path
 *
 * @package App\Models
 */
class Contract extends Model
{
    const STATE_NEW = 'new';
    const STATE_RENOVATION = 'renovation';
    const STATE_PENDING = 'pending';
    const STATE_SIGNED = 'signed';

    const STATUS_PENDING = 'pending';
    const STATUS_DRAFT = 'draft';
    const STATUS_READY = 'ready';
    const STATUS_SENT = 'sent';
    const STATUS_FINAL = 'final';

    const TYPE_INITIAL = 'initial';
    const TYPE_DRAFT = 'draft';
    const TYPE_RENOVATION = 'renovation';
    const TYPE_RESEND = 'resend';
    const TYPE_MODIFICATION = 'modification';

    const CONTRACT_SCRIPT_JOOMLA_PATH = 'feedback/contract-confirmation';

    const NON_UPDATABLE_FIELDS = [
        'property_id',
        'year'
    ];

    const CONTRACT_STATUS_LABEL = [
        'new_pending' => 'Nuevo (Edición)',
        'new_draft' => 'Nuevo (Borrador listo)',
        'new_ready' => 'Nuevo (Initial listo)',
        'renovation_pending' => 'Renovación (Edición)',
        'renovation_draft' => 'Renovación (Borrador Listo)',
        'renovation_ready' => 'Renovación (Renovacion listo)',
        'pending_sent' => 'Enviado a propietario - Pendiente de firma',
        'signed_final' => 'Firmado por propietario'

    ];

    const REPLICATABLE_FIELDS = [
        'changeover_day',
        'collaboration_type',
        'changeover_day',
        'changeover_day_lnges',
        'accommodation_options',
        'accommodation_options_lnges',
        'mandatory_additional_costs',
        'short_booking_conditions',
        'long_booking_conditions',
        'remote_id'
    ];

    const REQUIRED_FIELDS = [
        'property.owners.0.communication_language' => 'Idioma del contrato (Gestor de Roles - Joomla)',
        'property.gc_colaborator' => '0. ¿Con quíen se cierra el acuerdo?',
        'property.gc_entity' => '0. Entidad',
        'property.gc_tourism_record' => '0. Registro de turismo -> Número de turismo',
        'property.gc_availavility_communication' => '1. Cómo se informa la disponibilidad',
        'collaboration_type' => '2. Tipo de colaboración',
        'property.nightrestriction.{{year}}' => '3.1. Restricciones por noche',
        'property.gc_restrictions_on_persons.restriction' => '3.2. Restricciones por personas',
        'property.gc_restrictions_on_pool.restrictionOnPool' => '3.3. Restricciones de la piscina',
        'property.gc_restrictions_on_events' => '3.4. Restricciones de eventos',
        'property.price.{{year}}' => '4.1. Importes a percibir el propietario',
        'long_booking_conditions.reduction' => '4.2. Reducción estancias largas',
        'mandatory_additional_costs.hasAdditionalCost' => '4.3. Costes adicionales obligatorios para el cliente',
        'property.iban_id' => '6. Iban',
        'property.gc_cancellation_policy_owner_type' => '7.1. Política de cancelaciones con propietario',
        'property.gc_cancellation_policy_owner_special' => '7.2. Política de cancelaciones con cliente',
        'property.gc_check_in_out.checkInFrom' => '8. Hora de entrada y salida (check-in/check-out) -> Hora de entrada (check-in) desde',
        'property.gc_check_in_out.checkInTo' => '8. Hora de entrada y salida (check-in/check-out) -> Hora de entrada (check-in) hasta',
        'property.gc_check_in_out.checkOut' => '8. Hora de entrada y salida (check-in/check-out) -> Hora de salida (check-out)',
        'property.pets' => '9. Política de mascotas'
    ];

    protected $table = 'ohdi9_avz_contracts';

    protected $casts = [
        'property_id' => 'int',
        'year' => 'int',
        'long_booking_conditions' => 'array',
        'short_booking_conditions' => 'array',
        'mandatory_additional_costs' => 'array',
        'collaboration_type' => 'array'
    ];

    protected $fillable = [
        'property_id',
        'year',
        'state',
        'status',
        'changeover_day',
        'collaboration_type',
        'changeover_day',
        'changeover_day_lnges',
        'accommodation_options',
        'accommodation_options_lnges',
        'state',
        'status',
        'created_at',
        'updated_at',
        'mandatory_additional_costs',
        'short_booking_conditions',
        'long_booking_conditions',
        'published',
        'contract_file_path'
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function property()
    {
        return $this->belongsTo(Property::class, 'property_id')->with(Property::relations);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function contractsHistory()
    {
        return $this->hasMany(ContractHistory::class, 'contract_id', 'id')
            ->orderByDesc('created_at');
    }

    public static function retrieveDefaultInfo($contractData): array
    {
        // Copy property static fields to contract only if new contract in new contract system
        if ($contractDataLastYear = self::existsPreviousYear($contractData)) {
            $contractData = self::addLastYearInfoToRequest($contractData, $contractDataLastYear);
            $propertyData = Property::loadByIdWithRelations($contractData['property_id']);
            $contractData['property'] = $propertyData;
        } else {
            $propertyData = Property::loadByIdWithRelations($contractData['property_id']);

            // Changeover_day
            $propertyDataPastContractData = $propertyData['price'][$contractData['year']] ?? false;
            if ($propertyDataPastContractData) {
                $contractData['changeover_day'] =
                    strip_tags($propertyDataPastContractData['changeover_day'] ?? '');
                $contractData['changeover_day_lnges'] =
                    strip_tags($propertyDataPastContractData['changeover_day_lnges'] ?? '');

                // Accomodation_options
                $contractData['accommodation_options'] =
                    strip_tags($propertyDataPastContractData['accommodation_options'] ?? '');
                $contractData['accommodation_options_lnges'] =
                    strip_tags($propertyDataPastContractData['accommodation_options_lnges'] ?? '');
            }
        }

        return Contract::calculateNewStateStatus($contractData);
    }

    /**
     * @param $contractData
     * @return array
     */
    public static function GetButtons($contractData): array
    {
        $buttons = [];
        if (!isset($contractData['id'])) {
            return $buttons;
        }
        $existPreviousYearContract = self::existsPreviousYear($contractData) && self::signedPreviousYear($contractData);
        switch ($contractData['state'].'-'.$contractData['status']) {
            case self::STATE_RENOVATION . '-' . self::STATUS_PENDING:
            case self::STATE_NEW.'-'.self::STATUS_PENDING:
                $buttons[] = ['label' => 'pdf', 'url' => 'contracts/pdf/'.$contractData['id'].'/draft'];
                break;
            case self::STATE_RENOVATION . '-' . self::STATUS_DRAFT:
            case self::STATE_NEW.'-'.self::STATUS_DRAFT:
                $buttons[] = ['label' => 'draft', 'url' => 'contracts/send/'.$contractData['id'].'/draft'];
                $buttons[] = ['label' => 'pdf', 'url' => 'contracts/pdf/'.$contractData['id'].'/draft'];
                break;
            case self::STATE_NEW.'-'.self::STATUS_READY:
                $buttons[] = ['label' => 'initial', 'url' => 'contracts/send/'.$contractData['id'].'/initial'];
                $buttons[] = ['label' => 'draft', 'url' => 'contracts/send/'.$contractData['id'].'/draft'];
                $buttons[] = ['label' => 'pdf', 'url' => 'contracts/pdf/'.$contractData['id'].'/initial'];
                break;
            case self::STATE_RENOVATION.'-'.self::STATUS_READY:
                $buttons[] = ['label' => 'draft', 'url' => 'contracts/send/'.$contractData['id'].'/draft'];
                if ($existPreviousYearContract) {
                    $buttons[] = ['label' => 'renovation', 'url' => 'contracts/send/'.$contractData['id'].'/renovation'];
                    $buttons[] = ['label' => 'pdf', 'url' => 'contracts/pdf/' . $contractData['id'] . '/renovation'];
                }
                break;
            case self::STATE_PENDING.'-'.self::STATUS_SENT:
                // RT request to delete resend button
                //$buttons[] = ['label' => 'resend', 'url' => 'contracts/send/'.$contractData['id'].'/resend'];
                $buttons[] = ['label' => 'initial', 'url' => 'contracts/send/'.$contractData['id'].'/initial'];
                $buttons[] = ['label' => 'pdf', 'url' => 'contracts/pdf/'.$contractData['id'].'/initial'];
                break;
            case self::STATE_SIGNED.'-'.self::STATUS_FINAL:
                //$buttons[] = ['label' => 'resend', 'url' => 'contracts/send/'.$contractData['id'].'/resend'];
                $buttons[] = ['label' => 'modification', 'url' => 'contracts/send/'.$contractData['id'].'/modification'];
                $buttons[] = ['label' => 'pdf', 'url' => 'contracts/pdf/'.$contractData['id'].'/initial'];
                break;
        }
        return $buttons;
    }

    /**
     * Calculate state/status only for contracts
     *
     * @param $contractData
     * @return array
     */
    public static function calculateNewStateStatus($contractData): array
    {
        Log::channel('status_log')->info(($contractData['id']??'NEW'). ' - '.__METHOD__.' - line '.__LINE__.
            ' - state: '.$contractData['state'].' - status: '.$contractData['status'].
            ' - $contractData', [$contractData]);
        $contractData['status'] = self::STATUS_PENDING;
        if (self::existsPreviousYear($contractData) && self::signedPreviousYear($contractData)){
            $contractData['state'] = self::STATE_RENOVATION;
            $requiredFieldRemaining = self::requiredFields($contractData);
            if (count($requiredFieldRemaining) == 0) {
                $contractData['status'] = self::STATUS_READY;
                $contractData['signed_at'] = date("Y-m-d H:i:s");
            } elseif (self::drafStatus($contractData)) {
                $contractData['status'] = self::STATUS_DRAFT;
            }
        }
        Log::channel('status_log')->info(($contractData['id']??'NEW'). ' - '.__METHOD__.' - line '.__LINE__.
            ' - state: '.$contractData['state'].' - status: '.$contractData['status'].
            ' - $contractData', [$contractData]);
        return $contractData;
    }

    /**
     * Update state/status if neccessary
     *
     * @param $contractData
     * @param bool $hasChanged
     * @return array
     */
    public static function updateStateStatus($contractData, bool &$hasChanged): array
    {
        Log::channel('status_log')->info(($contractData['id']??'NEW'). ' - '.__METHOD__.' - line '.__LINE__.
            ' - state: '.$contractData['state'].' - status: '.$contractData['status'].
            ' - $contractData', [$contractData]);
        $arrAutoUpdateStatus = ['new', 'renovation'];
        if (in_array($contractData['state'], $arrAutoUpdateStatus)) {
            $requiredFieldRemaining = self::requiredFields($contractData);
            if (count($requiredFieldRemaining) == 0) {
                $contractData['status'] = self::STATUS_READY;
            } elseif (self::drafStatus($contractData)) {
                $contractData['status'] = self::STATUS_DRAFT;
            } else {
                // Caso que se elimine alguna informacion Volvemos a status pending?
                $contractData['status'] = self::STATE_PENDING;
            }
            $hasChanged = true;
        }
        if ($hasChanged) {
            Log::channel('status_log')->info(($contractData['id'] ?? 'NEW') . ' - ' . __METHOD__ . ' - line ' . __LINE__ .
                ' - state: '.$contractData['state'].' - status: '.$contractData['status'].
                ' - $contractData', [$contractData]);
        }
        return $contractData;
    }

    /**
     * @param $contractData
     * @param Contract $contract
     * @param $request
     * @return array
     */
    public static function prepareAndValidateEnteredData($contractData, Contract $contract, $request): array
    {
        foreach (self::NON_UPDATABLE_FIELDS as $removeField) {
            unset($contractData[$removeField]);
        }
        /*
        $keysFromRequest = array_keys($contractData);
        if ( !empty(array_intersect($keysFromRequest, SELF::NON_UPDATABLE_FIELDS))) {
            throw new Exception('Invalid update data');
        }
        */
        $contractData['state'] = $contract->state;
        $contractData['status'] = $contract->status;
        $contractData['year'] = $contract->year;
        $contractData['updated_at'] = date("Y-m-d H:i:s");

        return $contractData;
    }

    /**
     * @param $contractData
     * @return int
     */
    public static function existsPreviousYear($contractData)
    {
        $result  = Contract::where('property_id', $contractData['property_id'])
                        ->where('year', ($contractData['year']-1))
                        ->first();

        return $result ?: false;
    }

    /**
     * @param $contractData
     * @return int
     */
    public static function signedPreviousYear($contractData)
    {
        $result  = Contract::where('property_id', $contractData['property_id'])
            ->where('year', ($contractData['year']-1))
            ->where('state', 'signed')
            ->first();

        return $result ?: false;
    }

    public static function requiredFields($contractData): array
    {
        $requiredFields = [];
        foreach (self::REQUIRED_FIELDS as $requireField => $label) {
            $requireField = str_replace('{{year}}', $contractData['year'], $requireField);
            $fields = explode('.', $requireField);
            $cont = 1;
            $aux = null;
            foreach ($fields as $field){
                if ($cont == 1) {
                    $aux = $contractData;
                }
                if (!isset($aux)) {
                    $requiredFields[] = $label;
                    break;
                } else {
                    if ($field == 'gc_tourism_record') {
                        if ($aux['gc_tourism_record_status'] == 2 && (!isset($aux[$field]) || $aux[$field]=='')) {
                            $requiredFields[] = $label;
                        }
                        $aux = $aux['gc_tourism_record_status'];
                        break;
                    }
                    // Check if text empty on SPECIAL cancellation type
                    if ($field == 'gc_cancellation_policy_owner_type' &&
                        $aux[$field] == 'SPECIAL' &&
                        (
                            !isset($aux['gc_cancellation_policy_owner_special']['en']) ||
                            !isset($aux['gc_cancellation_policy_owner_special']['es'])
                        )
                    ) {
                            $requiredFields[] = $label;
                            break;

                    }
                    if ($field == 'iban_id' && $aux[$field] == 0) {
                        $requiredFields[] = $label;
                        break;
                    }
                    if (!isset($aux[$field]) ||$field == 'communication_language' && empty($aux[$field])) {
                        $requiredFields[] = $label;
                        break;
                    }
                }
                $aux = $aux[$field];
                $cont++;
            }
            if (!isset($aux) || $aux==='') {
                $requiredFields[] = $label;
            }
        }
        return $requiredFields;
    }

    public static function drafStatus($contractData): bool
    {
        $propertyData = $contractData['property'] ?? false;
        if (!$propertyData ) {
            return false;
        }
        $ownerInfo = $contractData['property']['owners'][0] ?? false;
        if (!$ownerInfo) {
            return false;
        }

        $communicationLanguage = $ownerInfo['communication_language'];
        if (empty($communicationLanguage)){
            return false;
        }

        return true;
    }

    /**
     * Return array with model load parsed data
     *
     * @param int $id
     * @return mixed
     */
    public static function loadByIdWithRelations(int $id): mixed
    {
        $contract = Contract::find($id);
        return self::loadWithRelations($contract);
    }

    /**
     * Return array with model load parsed data
     *
     * @param Contract $contract
     * @return mixed
     */
    public static function loadWithRelations(Contract $contract): mixed
    {
        $contractResource = new ContractResource($contract->load('property'));
        $contractData = $contractResource->toArray(new Request());
        return json_decode(json_encode($contractData), true);
    }

    /**
     * @param array $contract
     * @param $contractLastYear
     * @return array
     */
    public static function addLastYearInfoToRequest(array $contract, $contractLastYear): array
    {
        foreach (self::REPLICATABLE_FIELDS as $field) {
            $contract[$field] = $contractLastYear->{$field};
        }

        return $contract;
    }
}
