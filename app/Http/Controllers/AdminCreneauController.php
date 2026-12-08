<?php

namespace App\Http\Controllers;

use App\Models\Creneau;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCreneauController extends Controller
{
    // Liste de tous les créneaux (avec qui a réservé) + formulaire de création
    public function index(): View
    {
        $creneaux = Creneau::with('reservation.user')
            ->orderBy('jour')
            ->orderBy('debut')
            ->get();

        return view('admin.creneaux.index', ['creneaux' => $creneaux]);
    }

    // Création d'un créneau
    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'jour' => ['required', 'date', 'after_or_equal:today'],
            'debut' => ['required', 'date_format:H:i'],
            'fin' => ['required', 'date_format:H:i', 'after:debut'],
        ], [
            'jour.required' => 'Le jour est obligatoire.',
            'jour.date' => 'Le jour n\'est pas valide.',
            'jour.after_or_equal' => 'Le jour ne peut pas être dans le passé.',
            'debut.required' => 'L\'heure de début est obligatoire.',
            'debut.date_format' => 'L\'heure de début n\'est pas valide.',
            'fin.required' => 'L\'heure de fin est obligatoire.',
            'fin.date_format' => 'L\'heure de fin n\'est pas valide.',
            'fin.after' => 'L\'heure de fin doit être après l\'heure de début.',
        ]);

        // Pas de chevauchement avec un créneau existant le même jour
        $chevauche = Creneau::whereDate('jour', $donnees['jour'])
            ->where('debut', '<', $donnees['fin'])
            ->where('fin', '>', $donnees['debut'])
            ->exists();

        if ($chevauche) {
            return back()
                ->withErrors(['creneau' => 'Ce créneau chevauche un créneau existant.'])
                ->withInput();
        }

        Creneau::create($donnees);

        return back()->with('succes', 'Créneau créé.');
    }

    // Suppression : refusée si le créneau est déjà réservé
    // (la réservation serait supprimée en cascade par la base)
    public function destroy(Creneau $creneau): RedirectResponse
    {
        if ($creneau->reservation()->exists()) {
            return back()->withErrors(['creneau' => 'Ce créneau est réservé, impossible de le supprimer.']);
        }

        $creneau->delete();

        return back()->with('succes', 'Créneau supprimé.');
    }
}
