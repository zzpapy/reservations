<?php

namespace Tests\Feature;

use App\Models\Creneau;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiReservationTest extends TestCase
{
    use RefreshDatabase;

    private function creneau(): Creneau
    {
        return Creneau::create([
            'jour' => now()->addDay()->toDateString(),
            'debut' => '09:00',
            'fin' => '10:00',
        ]);
    }

    public function test_sans_token_on_ne_peut_pas_reserver(): void
    {
        $creneau = $this->creneau();

        $this->postJson("/api/creneaux/{$creneau->id}/reserver")->assertStatus(401);
    }

    public function test_un_utilisateur_avec_token_reserve_un_creneau_libre(): void
    {
        $user = User::factory()->create();
        $creneau = $this->creneau();
        Sanctum::actingAs($user);

        $this->postJson("/api/creneaux/{$creneau->id}/reserver")
            ->assertStatus(201)
            ->assertJsonPath('data.disponible', false);

        $this->assertDatabaseHas('reservations', [
            'user_id' => $user->id,
            'creneau_id' => $creneau->id,
        ]);
    }

    public function test_un_creneau_deja_reserve_renvoie_409(): void
    {
        $creneau = $this->creneau();
        Reservation::create([
            'user_id' => User::factory()->create()->id,
            'creneau_id' => $creneau->id,
        ]);

        Sanctum::actingAs(User::factory()->create());

        $this->postJson("/api/creneaux/{$creneau->id}/reserver")->assertStatus(409);
    }

    public function test_un_utilisateur_annule_sa_reservation(): void
    {
        $user = User::factory()->create();
        $reservation = Reservation::create([
            'user_id' => $user->id,
            'creneau_id' => $this->creneau()->id,
        ]);
        Sanctum::actingAs($user);

        $this->deleteJson("/api/reservations/{$reservation->id}")->assertNoContent();

        $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);
    }

    public function test_on_ne_peut_pas_annuler_la_reservation_d_un_autre(): void
    {
        $reservation = Reservation::create([
            'user_id' => User::factory()->create()->id,
            'creneau_id' => $this->creneau()->id,
        ]);
        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/reservations/{$reservation->id}")->assertStatus(403);

        $this->assertDatabaseHas('reservations', ['id' => $reservation->id]);
    }

    public function test_sans_token_la_liste_des_reservations_renvoie_401(): void
    {
        $this->getJson('/api/reservations')->assertStatus(401);
    }

    public function test_la_liste_ne_contient_que_mes_reservations(): void
    {
        $moi = User::factory()->create();
        $reservation = Reservation::create([
            'user_id' => $moi->id,
            'creneau_id' => $this->creneau()->id,
        ]);
        Reservation::create([
            'user_id' => User::factory()->create()->id,
            'creneau_id' => $this->creneau()->id,
        ]);
        Sanctum::actingAs($moi);

        $this->getJson('/api/reservations')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $reservation->id)
            ->assertJsonPath('data.0.creneau.debut', '09:00');
    }
}
