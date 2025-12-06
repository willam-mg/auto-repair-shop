<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ClienteResource extends JsonResource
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
            'nombre_completo' => $this->nombre_completo,
            'email' => $this->email,
            'celular' => $this->celular,
            'player_id' => $this->player_id,
            'src_foto' => $this->src_foto,
            'foto' => $this->foto,
            'foto_thumbnail' => $this->foto_thumbnail,
            'foto_thumbnail_sm' => $this->foto_thumbnail_sm,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'count_total_arboles' => $this->count_total_arboles,
            'count_total_mes_arboles' => $this->count_total_mes_arboles,
        ];
    }
}
