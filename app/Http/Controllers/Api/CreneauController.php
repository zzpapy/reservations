<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CreneauResource;
use App\Models\Creneau;

class CreneauController extends Controller
{
    public function index()
    {
        $creneaux = Creneau::with('reservation')
            ->orderBy('jour')
            ->orderBy('debut')
            ->get();

        return CreneauResource::collection($creneaux);
    }
}
