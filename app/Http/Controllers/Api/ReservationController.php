<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CreneauResource;
use App\Http\Resources\ReservationResource;
use App\Models\Creneau;
use App\Models\Reservation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ReservationController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $reservations = Reservation::where('user_id', $request->user()->id)
            ->with('creneau.reservation')
            ->get()
            ->sortBy(fn (Reservation $r) => $r->creneau->jour->toDateString().$r->creneau->debut)
            ->values();

        return ReservationResource::collection($reservations);
    }

    public function store(Request $request, Creneau $creneau): JsonResponse
    {
        if ($creneau->reservation()->exists()) {
            return response()->json(['message' => 'Ce créneau est déjà réservé.'], 409);
        }

        Reservation::create([
            'user_id' => $request->user()->id,
            'creneau_id' => $creneau->id,
        ]);

        return response()->json([
            'message' => 'Créneau réservé.',
            'data' => new CreneauResource($creneau->fresh('reservation')),
        ], 201);
    }

    public function destroy(Request $request, Reservation $reservation): Response|JsonResponse
    {
        if ($reservation->user_id !== $request->user()->id) {
            return response()->json(['message' => 'Cette réservation ne vous appartient pas.'], 403);
        }

        $reservation->delete();

        return response()->noContent();
    }
}
