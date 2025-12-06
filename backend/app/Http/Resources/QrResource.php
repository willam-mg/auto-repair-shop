<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class QrResource extends JsonResource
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
            'qr' => $this->qr,
            'src_qr' => $this->src_qr,
            'fecha' => $this->fecha,
            'hora' => $this->hora,
            'user_id' => $this->user_id,
        ];
    }
}
