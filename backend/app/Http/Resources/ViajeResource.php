<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ViajeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        $viajeTaxisMapeados = [];
        foreach ($this->viajeTaxis as $viajeTaxi) {
            $viajeTaxisMapeados[$viajeTaxi->id] = $viajeTaxi;
        }

        return [
            ...parent::toArray($request),
            // appends
            'cliente' => $this->cliente ? new ClienteResource($this->cliente) : null,
            'taxi' => $this->taxi ? new TaxiResource($this->taxi) : null,

            // relationships
            // 'viajeTaxis' => $this->viajeTaxis,
            'viajeTaxis' => $viajeTaxisMapeados,
            'ridePositions' => count($this->ridePositions) > 0 ? $this->ridePositions : []
        ];
    }
}
