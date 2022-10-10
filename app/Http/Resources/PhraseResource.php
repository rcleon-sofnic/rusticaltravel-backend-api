<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PhraseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $data = parent::toArray($request);
        $data = $this->getParsedData($data);
        return json_decode(json_encode($data));
    }

    /**
     * @param $data
     * @return void
     */
    public function getParsedData($data)
    {
        $arrDataByType = [];
        foreach ($data as $record) {
            $record['descripcion'] = strip_tags($record['descripcion']);
            $record['descripcion_lnges'] = strip_tags($record['descripcion_lnges']);
            $arrDataByType[$record['tipo']][] = $record;
        }

        return $arrDataByType;
    }
}
