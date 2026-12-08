<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CreneauResource extends JsonResource
{
    // Décrit COMMENT un Creneau est transformé en JSON (ce qu'on expose, et sous quelle forme)
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'jour' => $this->jour->toDateString(),
            'debut' => $this->debutCourt,
            'fin' => $this->finCourt,
            'disponible' => $this->reservation === null,
        ];
    }
}
