<?php

namespace App\Http\Controllers;

use App\Mail\ReservationAnnulee;
use App\Models\Reservation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class AdminReservationController extends Controller
{
    /**
     * Liste de toutes les réservations, tous utilisateurs confondus.
     */
    public function index(): View
    {
        $reservations = Reservation::with(['user', 'creneau'])
            ->get()
            ->sortBy(fn (Reservation $reservation) => $reservation->creneau->jour->toDateString().' '.$reservation->creneau->debut)
            ->values();

        return view('admin.reservations.index', compact('reservations'));
    }

    /**
     * Annule la réservation d'un utilisateur et le prévient par mail.
     */
    public function destroy(Request $request, Reservation $reservation): RedirectResponse
    {
        $donnees = $request->validate([
            'motif' => ['nullable', 'string', 'max:255'],
        ]);

        // On charge les infos avant la suppression : le mail en a besoin.
        $reservation->load(['user', 'creneau']);
        $reservation->delete();

        $email = $reservation->user->email;

        try {
            Mail::to($reservation->user)->send(
                new ReservationAnnulee($reservation, $donnees['motif'] ?? null)
            );
        } catch (Throwable $erreur) {
            report($erreur);

            return back()->with('succes', "Réservation annulée, mais le mail n'a pas pu être envoyé à {$email}.");
        }

        return back()->with('succes', "Réservation annulée, un mail a été envoyé à {$email}.");
    }
}
