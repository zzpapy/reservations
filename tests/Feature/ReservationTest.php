<?php

namespace Tests\Feature;

use App\Models\Creneau;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReservationTest extends TestCase
{
    use RefreshDatabase;

    private function creneau(): Creneau
    {
        return Creneau::create([
            'jour' => '2026-12-14',
            'debut' => '09:00',
            'fin' => '10:00',
        ]);
    }

    public function test_un_visiteur_ne_peut_pas_reserver(): void
    {
        $creneau = $this->creneau();

        $this->post(route('reservations.store', $creneau))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_un_utilisateur_peut_reserver_un_creneau_libre(): void
    {
        $user = User::factory()->create();
        $creneau = $this->creneau();

        $this->actingAs($user)
            ->post(route('reservations.store', $creneau))
            ->assertRedirect(route('creneaux.index'));

        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'creneau_id' => $creneau->id,
        ]);
    }

    public function test_un_creneau_deja_reserve_ne_peut_pas_etre_reserve_deux_fois(): void
    {
        $premier = User::factory()->create();
        $second = User::factory()->create();
        $creneau = $this->creneau();

        Reservation::create([
            'user_id' => $premier->id,
            'creneau_id' => $creneau->id,
        ]);

        $this->actingAs($second)
            ->post(route('reservations.store', $creneau))
            ->assertSessionHasErrors('creneau');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_un_utilisateur_peut_annuler_sa_reservation(): void
    {
        $user = User::factory()->create();
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'creneau_id' => $this->creneau()->id,
        ]);

        $this->actingAs($user)
            ->delete(route('reservations.destroy', $reservation))
            ->assertRedirect();

        $this->assertDatabaseCount('reservations', 0);
    }

    public function test_un_utilisateur_ne_peut_pas_annuler_la_reservation_d_un_autre(): void
    {
        $proprietaire = User::factory()->create();
        $intrus = User::factory()->create();
        $reservation = Reservation::create([
            'user_id' => $proprietaire->id,
            'creneau_id' => $this->creneau()->id,
        ]);

        $this->actingAs($intrus)
            ->delete(route('reservations.destroy', $reservation))
            ->assertForbidden();

        $this->assertDatabaseCount('reservations', 1);
    }
}