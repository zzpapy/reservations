<?php

namespace App\Http\Controllers;

use App\Models\Creneau;
use Illuminate\View\View;

class CreneauController extends Controller
{
    public function index(): View
    {
        $creneaux = Creneau::with('reservation')
            ->orderBy('jour')
            ->orderBy('debut')
            ->get();

        return view('creneaux.index', ['creneaux' => $creneaux]);
    }
}