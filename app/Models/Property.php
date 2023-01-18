<?php

/**
 * Created by Reliese Model.
 */

namespace App\Models;

use App\Http\Resources\PropertyResource;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Class Property
 *
 * @property int $id
 * @property string $referencia
 * @property int $propietario_id
 * @property int $level_id
 * @property string $location_1_texto
 * @property string $location_1_texto_lnges
 * @property int $location_1_level_id
 * @property int $location_1_articulo_id
 * @property string $location_2_texto
 * @property string $location_2_texto_lnges
 * @property int $location_2_level_id
 * @property int $location_2_articulo_id
 * @property string $location_3_texto
 * @property string $location_3_texto_lnges
 * @property int $location_3_level_id
 * @property int $location_3_articulo_id
 * @property int $luxury
 * @property string $name
 * @property string $title
 * @property string $title_lnges
 * @property string $highlights
 * @property string $highlights_lnges
 * @property string $introduction
 * @property string $introduction_lnges
 * @property string $description
 * @property string $description_new
 * @property string $description_new_lnges
 * @property string $facilities
 * @property string $facilities_lnges
 * @property string $bathrooms
 * @property string $bathrooms_info
 * @property string $bedrooms
 * @property string $bedrooms_info
 * @property string $sleeps_online
 * @property string $sleeps_online_lnges
 * @property int $sleeps_min
 * @property int $sleeps_max
 * @property int $adults_max
 * @property int $price_range_min
 * @property int $price_range_max
 * @property string $type
 * @property string $setting
 * @property string $setting_lnges
 * @property string $pool
 * @property int $large_vilas
 * @property string $large_vilas_info
 * @property int $wifi
 * @property string $wifi_info
 * @property int $near_village
 * @property string $near_village_info
 * @property int $swimming_pool
 * @property string $swimming_pool_info
 * @property string $swimming_pool_info_lnges
 * @property int $private
 * @property string $private_info
 * @property int $close_to_sea
 * @property string $close_to_sea_info
 * @property int $pets
 * @property string $pets_info
 * @property int $filters_idx
 * @property int $type_hp
 * @property int $featured
 * @property int $published
 * @property Carbon $publish_up
 * @property Carbon $publish_down
 * @property Carbon $created
 * @property Carbon $modified
 * @property int $approved
 * @property string $metakey
 * @property string $metadesc
 * @property int $hits
 * @property int $ordering
 * @property string $contenido
 * @property string $agent_link1
 * @property string $agent_link1_notes
 * @property string $agent_link2
 * @property string $agent_link2_notes
 * @property string $agent_link3
 * @property string $address
 * @property string $observation_arrivals
 * @property string $info_on_arrival
 * @property string $resto_campos
 * @property string $location_and_distances
 * @property string $location_and_distances_lnges
 * @property string $gps_coordenadas
 * @property string $gps_notes
 * @property string $gps_notes_lnges
 * @property string $city
 * @property string $city_lnges
 * @property string $province
 * @property string $province_lnges
 * @property string $country
 * @property string $country_lnges
 * @property string $map_area
 * @property string $airports
 * @property string $pdfs_asignados
 * @property string $borrar
 * @property Carbon $last_update
 * @property Carbon $rt_update
 * @property Carbon $last_owner_update
 * @property Carbon $last_rt_update
 * @property string $changeover_day
 * @property int $paga_en_cash
 * @property int $iban_id
 * @property string $cuenta
 * @property string $titular
 * @property int $dias_pago
 * @property int $anticipo
 * @property int $anticipo_cantidad
 * @property string $notas_payment
 * @property string $notas_payment_visibles
 * @property string $notas_payment_dinamicas
 * @property bool $datos_contrato_modificados
 * @property Carbon $fecha_modificacion_contrato
 * @property int $security_deposit
 * @property int $security_deposit_managed_by_rustical
 * @property string $security_deposit_cash
 * @property string $security_deposit_cash_other
 * @property string $banner_image
 * @property string $banner_image_movil
 * @property string $banner_text
 * @property string $banner_description
 * @property string $last_selected_tab
 * @property int $cancelation_policies_override
 * @property int $dias_percent_25
 * @property int $dias_percent_50
 * @property int $dias_percent_75
 * @property int $dias_percent_100
 * @property string $procedure
 * @property string $information_about_this_propertie
 * @property string $pdf_liaison_file
 * @property string $pdf_liaison_file_lnges
 * @property string $pdf_liaison_file_propietario
 * @property string $liason_sent_information
 * @property int $covid19_policy_enabled
 * @property int $enable_synchronization
 * @property string $gc_colaborator
 * @property string $gc_entity
 * @property int $gc_tourism_record_status
 * @property string $gc_tourism_record
 * @property string $gc_availavility_communication
 * @property string $gc_restrictions_on_persons
 * @property string $gc_restrictions_on_pool
 * @property int|null $gc_restrictions_on_events
 * @property string $gc_short_booking_conditions
 * @property string $gc_long_booking_conditions
 * @property string $gc_cancellation_policy_owner
 * @property string $gc_check_in_out
 * @property int|null $gc_pet_policy
 * @property string|null $gc_pet_policy_info
 * @property string $gc_special_clauses
 * @property string $gc_cancellation_policy_owner_type
 * @property string $gc_cancellation_policy_owner_special
 * @property int $gc_procedure_enable
 * @property string $gc_procedure
 *
 * @package App\Models
 */
class Property extends Model
{
    protected $table = 'ohdi9_avz_properties';
	public $timestamps = false;
    const relations = ['icsLinks', 'owners', 'iban', 'price', 'nightrestriction'];

    protected $casts = [
        'propietario_id' => 'int',
        'level_id' => 'int',
        'location_1_level_id' => 'int',
        'location_1_articulo_id' => 'int',
        'location_2_level_id' => 'int',
        'location_2_articulo_id' => 'int',
        'location_3_level_id' => 'int',
        'location_3_articulo_id' => 'int',
        'luxury' => 'int',
        'sleeps_min' => 'int',
        'sleeps_max' => 'int',
        'adults_max' => 'int',
        'price_range_min' => 'int',
        'price_range_max' => 'int',
        'large_vilas' => 'int',
        'wifi' => 'int',
        'near_village' => 'int',
        'swimming_pool' => 'int',
        'private' => 'int',
        'close_to_sea' => 'int',
        'pets' => 'int',
        'filters_idx' => 'int',
        'type_hp' => 'int',
        'featured' => 'int',
        'published' => 'int',
        'approved' => 'int',
        'hits' => 'int',
        'ordering' => 'int',
        'paga_en_cash' => 'int',
        'iban_id' => 'int',
        'dias_pago' => 'int',
        'anticipo' => 'int',
        'anticipo_cantidad' => 'int',
        'datos_contrato_modificados' => 'bool',
        'security_deposit' => 'int',
        'security_deposit_managed_by_rustical' => 'int',
        'cancelation_policies_override' => 'int',
        'dias_percent_25' => 'int',
        'dias_percent_50' => 'int',
        'dias_percent_75' => 'int',
        'dias_percent_100' => 'int',
        'covid19_policy_enabled' => 'int',
        'enable_synchronization' => 'int',
        'gc_tourism_record_status' => 'int',
        'gc_restrictions_on_events' => 'int',
        'gc_restrictions_on_persons' => 'array',
        'gc_restrictions_on_pool' => 'array',
        'gc_short_booking_conditions' => 'array',
        'gc_long_booking_conditions' => 'array',
        'gc_cancellation_policy_owner' => 'array',
        'gc_cancellation_policy_owner_special' => 'array',
        'gc_check_in_out' => 'array',
        'gc_pet_policy' => 'int',
        'gc_pet_policy_info' => 'array',
        'gc_special_clauses' => 'array',
        'gc_procedure_enabled' => 'int',
        'security_deposit_cash_other' => 'array'
    ];

    protected $dates = [
        'publish_up',
        'publish_down',
        'created',
        'modified',
        'last_update',
        'rt_update',
        'last_owner_update',
        'last_rt_update',
        'fecha_modificacion_contrato'
    ];

    protected $fillable = [
        'referencia',
        'propietario_id',
        'level_id',
        'location_1_texto',
        'location_1_texto_lnges',
        'location_1_level_id',
        'location_1_articulo_id',
        'location_2_texto',
        'location_2_texto_lnges',
        'location_2_level_id',
        'location_2_articulo_id',
        'location_3_texto',
        'location_3_texto_lnges',
        'location_3_level_id',
        'location_3_articulo_id',
        'luxury',
        'name',
        'title',
        'title_lnges',
        'highlights',
        'highlights_lnges',
        'introduction',
        'introduction_lnges',
        'description',
        'description_new',
        'description_new_lnges',
        'facilities',
        'facilities_lnges',
        'bathrooms',
        'bathrooms_info',
        'bedrooms',
        'bedrooms_info',
        'sleeps_online',
        'sleeps_online_lnges',
        'sleeps_min',
        'sleeps_max',
        'adults_max',
        'price_range_min',
        'price_range_max',
        'type',
        'setting',
        'setting_lnges',
        'pool',
        'large_vilas',
        'large_vilas_info',
        'wifi',
        'wifi_info',
        'near_village',
        'near_village_info',
        'swimming_pool',
        'swimming_pool_info',
        'swimming_pool_info_lnges',
        'private',
        'private_info',
        'close_to_sea',
        'close_to_sea_info',
        'pets',
        'pets_info',
        'filters_idx',
        'type_hp',
        'featured',
        'published',
        'publish_up',
        'publish_down',
        'created',
        'modified',
        'approved',
        'metakey',
        'metadesc',
        'hits',
        'ordering',
        'contenido',
        'agent_link1',
        'agent_link1_notes',
        'agent_link2',
        'agent_link2_notes',
        'agent_link3',
        'address',
        'observation_arrivals',
        'info_on_arrival',
        'resto_campos',
        'location_and_distances',
        'location_and_distances_lnges',
        'gps_coordenadas',
        'gps_notes',
        'gps_notes_lnges',
        'city',
        'city_lnges',
        'province',
        'province_lnges',
        'country',
        'country_lnges',
        'map_area',
        'airports',
        'pdfs_asignados',
        'borrar',
        'last_update',
        'rt_update',
        'last_owner_update',
        'last_rt_update',
        'changeover_day',
        'paga_en_cash',
        'iban_id',
        'cuenta',
        'titular',
        'dias_pago',
        'anticipo',
        'anticipo_cantidad',
        'notas_payment',
        'notas_payment_visibles',
        'notas_payment_dinamicas',
        'datos_contrato_modificados',
        'fecha_modificacion_contrato',
        'security_deposit',
        'security_deposit_managed_by_rustical',
        'security_deposit_cash',
        'security_deposit_cash_other',
        'banner_image',
        'banner_image_movil',
        'banner_text',
        'banner_description',
        'last_selected_tab',
        'cancelation_policies_override',
        'dias_percent_25',
        'dias_percent_50',
        'dias_percent_75',
        'dias_percent_100',
        'procedure',
        'information_about_this_propertie',
        'pdf_liaison_file',
        'pdf_liaison_file_lnges',
        'pdf_liaison_file_propietario',
        'liason_sent_information',
        'covid19_policy_enabled',
        'enable_synchronization',
        'gc_colaborator',
        'gc_entity',
        'gc_tourism_record_status',
        'gc_tourism_record',
        'gc_availavility_communication',
        'gc_restrictions_on_persons',
        'gc_restrictions_on_pool',
        'gc_restrictions_on_events',
        'gc_short_booking_conditions',
        'gc_long_booking_conditions',
        'gc_cancellation_policy_owner',
        'gc_check_in_out',
        'gc_pet_policy',
        'gc_pet_policy_info',
        'gc_special_clauses',
        'gc_cancellation_policy_owner_type',
        'gc_cancellation_policy_owner_special',
        'gc_procedure_enabled',
        'gc_procedure'
    ];

    public function contracts()
    {
        return $this->hasMany(Contract::class, 'property_id', 'id');
    }
    public function activeContracts()
    {
        return $this->hasMany(Contract::class, 'property_id', 'id')
            ->where('state','=','state1')
            ->orderByDesc('year');
    }

    public function contractsHistory()
    {
        return $this->hasMany(ContractHistory::class, 'property_id', 'id')
            ->orderByDesc('created_at');
    }

    public function owners()
    {
        return $this->HasManyThrough(
            \App\Models\Owner::class,
            \App\Models\UserProperty::class,
            'id_propiedad',
            'id',
            'id',
            'user_id')
                ->where('role_id', UserProperty::ROLE_ID_CONTRACTS)
                ->where('principal', 1);
    }

    public function icsLinks()
    {
        return $this->hasMany(PropertiesIcsLink::class, 'id_propiedad', 'id');
    }

    public function iban()
    {
        return $this->belongsTo(Iban::class, 'iban_id');
    }

    public function price()
    {
        return $this->hasMany(Price::class, 'id_propiedad', 'id');
    }

    public function nightRestriction()
    {
        return $this->hasMany(NightRestriction::class, 'id_propiedad', 'id');
    }


    /**
     * @param $propertyData
     * @return mixed
     */
    public static function parsePropertyRawData($propertyData)
    {
        $propertyData['price'] = self::getPriceParsedData($propertyData);
        $propertyData['nightrestriction'] = self::getNightRestrictionsParsedData($propertyData);

        return $propertyData;
    }

    /**
     * @param $propertyData
     * @return array
     */
    public static function getPriceParsedData($propertyData): array
    {
        $prices = [];
        if (isset($propertyData['price'])){
            foreach ($propertyData['price'] as $priceInfo){
                $year = $priceInfo['year'];
                if (!isset($prices[$year])) {
                    $prices[$year]['descripcion'] = $priceInfo['descripcion'];
                    $prices[$year]['descripcion_lnges'] = $priceInfo['descripcion_lnges'];
                    $prices[$year]['com1'] = $priceInfo['com1'];
                    $prices[$year]['com1_cantidad'] = $priceInfo['com1_cantidad'];
                }
                $personasHasta = $priceInfo['personas_hasta'];
                $priceInfoParsed = [
                    'fecha_ini' => $priceInfo['fecha_ini'],
                    'fecha_fin' => $priceInfo['fecha_fin'],
                    'texto_personas' => $priceInfo['texto_personas'],
                    'texto_personas_lnges' => $priceInfo['texto_personas_lnges'],
                    'cost_price' => $priceInfo['cost_price'],
                    'margin' => $priceInfo['margin'],
                    'sell_price' => $priceInfo['sell_price'],
                    'tipo' => $priceInfo['tipo'],
                    'com1' => $priceInfo['com1_price']
                ];
                if (is_numeric($priceInfo['com1_price']) && $priceInfo['com1_price']> 0) {
                    $prices[$year]['com1'] = 1;
                }
                $prices[$year]['prices_for_people'][$personasHasta][] = $priceInfoParsed;
            }
            $propertyData['price'] = $prices;
        }

        return $prices;
    }

    /**
     * @param $propertyData
     * @return array
     */
    public static function getNightRestrictionsParsedData($propertyData): array
    {
        // NightRestriction
        $nightRestrictions = [];
        if (isset($propertyData['nightrestriction'])){
            $nightrestrictionNewModes = [
                'MAX' => '7 nigths or multiple (MAX)',
                'MID' => '7 nigths minimum (MID)',
                'LOW' => '4 nigths minimum (LOW)'
            ];

            foreach ($propertyData['nightrestriction'] as $nightRestriction){
                $year = $nightRestriction['year'];
                $textoGaps = 'No gaps allowed';
                if ($nightRestriction['mode'] != 'MAX') {
                    $textoGaps = 'Gaps allowed';
                    if($nightRestriction['gaps'] > 0 && $nightRestriction['gaps'] <= 6) {
                        $textoGaps = $nightRestriction['gaps'].' day gap';
                    }
                }
                $nightRestrictionParsed = [
                    'night_restriction' => $nightrestrictionNewModes[$nightRestriction['mode']],
                    'range_of_dates' =>
                        date("l, d-m-Y", strtotime($nightRestriction['fecha_ini'])) . ' - ' .
                        date("l, d-m-Y", strtotime($nightRestriction['fecha_fin'])),
                    'gaps' => $textoGaps,
                    'special' => $nightRestriction['special'],
                    'fecha_ini' => $nightRestriction['fecha_ini'],
                    'fecha_fin' => $nightRestriction['fecha_fin'],
                    'mode' => $nightRestriction['mode']
                ];
                $nightRestrictions[$year][] = $nightRestrictionParsed;
            }
        }

        return $nightRestrictions;
    }

    /**
     * Return array with model load parsed data
     *
     * @param int $id
     * @return mixed
     */
    public static function loadByIdWithRelations(int $id): mixed
    {
        $property = Property::find($id);
        $propertyResource = new PropertyResource($property->load(Property::relations));
        $propertyData = $propertyResource->toArray(new Request());
        return json_decode(json_encode($propertyData), true);
    }

}
