<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class TaxiResource extends JsonResource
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
            'nombre' => $this->nombre,
            'apellido' => $this->apellido,
            'celular' => $this->celular,
            'ci' => $this->ci,
            'email' => $this->email,
            'fecha_nacimiento' => $this->fecha_nacimiento,
            'src_foto' => $this->src_foto,
            'credito_disponible' => $this->credito_disponible,
            'calificacion' => $this->calificacion,
            'player_id' => $this->player_id,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'car_color' => $this->car_color,
            'ano' => $this->ano,
            'numero_licencia' => $this->numero_licencia,
            'brand_car' => $this->brand_car,
            'modelo_auto' => $this->modelo_auto,
            'numero_placa' => $this->numero_placa,
            'tipo_vehiculo' => $this->tipo_vehiculo,
            'src_licencia_amberso' => $this->src_licencia_amberso,
            'src_licencia_reverso' => $this->src_licencia_reverso,
            'src_soat' => $this->src_soat,
            'src_foto_vehiculo' => $this->src_foto_vehiculo,
            'src_ruat' => $this->src_ruat,
            'user_id' => $this->user_id,
            'estado_filiacion' => $this->estado_filiacion,
            'empresa_id' => $this->empresa_id,
            'porcentaje_comision' => $this->porcentaje_comision,
            'porcentaje_comision_empresa' => $this->porcentaje_comision_empresa,
            'estado' => $this->estado,
            // appends
            'str_estado_filiacion' => $this->str_estado_filiacion,
            'nombre_completo' => $this->nombre_completo,
            'foto' => $this->foto,
            'foto_thumbnail' => $this->foto_thumbnail,
            'foto_thumbnail_sm' => $this->foto_thumbnail_sm,
            'licencia_amberso' => $this->licencia_amberso,
            'licencia_amberso_thumbnail' => $this->licencia_amberso_thumbnail,
            'licencia_amberso_thumbnail_sm' => $this->licencia_amberso_thumbnail_sm,
            'licencia_reverso' => $this->licencia_reverso,
            'licencia_reverso_thumbnail' => $this->licencia_reverso_thumbnail,
            'licencia_reverso_thumbnail_sm' => $this->licencia_reverso_thumbnail_sm,
            'soat' => $this->soat,
            'soat_thumbnail' => $this->soat_thumbnail,
            'soat_thumbnail_sm' => $this->soat_thumbnail_sm,
            'foto_vehiculo' => $this->foto_vehiculo,
            'foto_vehiculo_thumbnail' => $this->foto_vehiculo_thumbnail,
            'foto_vehiculo_thumbnail_sm' => $this->foto_vehiculo_thumbnail_sm,
            'ruat' => $this->ruat,
            'ruat_thumbnail' => $this->ruat_thumbnail,
            'ruat_thumbnail_sm' => $this->ruat_thumbnail_sm,
            'empresa' => $this->empresa_id ? $this->empresa : null,
            // relationships
            'viajes' => $this->whenLoaded('viajes', function () {
                return ViajeResource::collection($this->viajes);
            }),
            // function appends
            'totalViajes' => $this->getTotalViajes(),
            'totalComision' => $this->getTotalComision(),
            'totalComisionEmpresa' => $this->getTotalComisionEmpresa(),
            'count_total_arboles' => $this->count_total_arboles,
            'count_total_mes_arboles' => $this->count_total_mes_arboles,
        ];
    }
}
