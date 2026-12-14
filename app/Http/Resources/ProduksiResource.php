<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProduksiResource extends JsonResource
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
            'jenis_produksi_id' => $this->jenis_produksi_id,
            'kandang_id' => $this->kandang_id,
            'tgl_produksi' => $this->tgl_produksi,
            'jumlah' => $this->jumlah,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
