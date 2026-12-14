<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JenisTernakResource extends JsonResource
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
            'nama' => $this->nama,
            'suhu_min' => $this->suhu_min,
            'suhu_max' => $this->suhu_max,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
