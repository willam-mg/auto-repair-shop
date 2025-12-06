<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ViajeUpdatedResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array|\Illuminate\Contracts\Support\Arrayable|\JsonSerializable
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'fecha' => $this->fecha,
            'hora' => $this->hora,
            'estado_actualizado' => $this->estado_actualizado,
            'comentario' => $this->comentario,
            'viaje_id' => $this->viaje_id,
            // relacionships
            'viaje'=> $this->viaje
        ];
    }
}
