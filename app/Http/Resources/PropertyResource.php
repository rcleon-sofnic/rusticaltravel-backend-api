<?php

namespace App\Http\Resources;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Resources\Json\JsonResource;

class PropertyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        if ($this->resource instanceof Collection) {
            return $this->resource;
        }
        $propertyData = parent::toArray($request);
        $propertyData['price'] = $this->getPriceParsedData($propertyData);
        $propertyData['nightrestriction'] = $this->getNightRestrictionsParsedData($propertyData);
        return json_decode(json_encode($propertyData));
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
                    $prices[$year]['changeover_day'] = $priceInfo['changeover_day'] ?? '';
                    $prices[$year]['changeover_day_lnges'] = $priceInfo['changeover_day_lnges'] ?? '';
                    $prices[$year]['accommodation_options'] = $priceInfo['accommodation_options'] ?? '';
                    $prices[$year]['accommodation_options_lnges'] = $priceInfo['accommodation_options_lnges'] ?? '';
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
}
