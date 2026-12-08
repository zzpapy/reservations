<?php

namespace App\Http\Controllers;

use App\Models\Creneau;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReservationController extends Controller
{
    public function index(): View
    {
        $reservations = Reservation::with('creneau')
            ->where('user_id', auth()->id())
            ->get()
            ->sortBy(fn (Reservation $reservation) => $reservation->creneau->jour . $reservation->creneau->debut)
            ->values();

        return view('reservations.index', ['reservations' => $reservations]);
    }

    public function store(Creneau $creneau): RedirectResponse
    {
        if ($creneau->reservation()->exists()) {
            return back()->withErrors(['creneau' => 'Ce créneau est déjà réservé.']);
        }

        Reservation::create([
            'user_id' => auth()->id(),
            'creneau_id' => $creneau->id,
        ]);

        return redirect()
            ->route('creneaux.index')
            ->with('succes', 'Créneau réservé.');
    }

    public function destroy(Reservation $reservation): RedirectResponse
    {
        Gate::authorize('delete', $reservation);

        $reservation->delete();

        return back()->with('succes', 'Réservation annulée.');
    }
}