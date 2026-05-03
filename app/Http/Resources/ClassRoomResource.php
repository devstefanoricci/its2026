<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClassRoomResource extends JsonResource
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
            'nome_classe' => $this->nome,
            'slug' => $this->slug,
            'studenti' => StudentResource::collection($this->whenLoaded('students')),
            'periodo' => [
                'inizio' => $this->data_inizio,
                'fine' => $this->data_fine,
            ]
        ];
    }
}
