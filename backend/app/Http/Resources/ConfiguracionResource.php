<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class ConfiguracionResource extends JsonResource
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
            'precio_por_km' => $this->precio_por_km,
            'porcentaje_empresa' => $this->porcentaje_empresa,
            'porcentaje' => $this->porcentaje,
            'activo' => $this->activo,
        ];
    }
}
