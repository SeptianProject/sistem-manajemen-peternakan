<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class KesehatanResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'client_id' => $this->client_id,
            'ternak_id' => $this->ternak_id,
            'petugas_id' => $this->petugas_id,
            'tindakan_id' => $this->tindakan_id,
            'tgl_pemeriksaan' => $this->tgl_pemeriksaan,
            'berat_badan' => $this->berat_badan,
            'suhu_badan' => $this->suhu_badan,
            'diagnosa' => $this->diagnosa,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
