<?php

namespace Tests\Feature;

use App\Mail\ReservationAnnulee;
use App\Models\Creneau;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class AdminReservationTest extends TestCase
{
    use RefreshDatabase;

    private function reservationDe(User $utilisateur): Reservation
    {
        $creneau = Creneau::query()->forceCreate([
            'jour' => '2026-12-14',
            'debut' => '09:00:00',
            'fin' => '10:00:00',
        ]);

        return Reservation::query()->forceCreate([
            'user_id' => $utilisateur->id,
            'creneau_id' => $creneau->id,
        ]);
    }

    public function test_un_visiteur_est_renvoye_vers_la_connexion(): void
    {
        $reservation = $this->reservationDe(User::factory()->create());

        $this->delete(route('admin.reservations.destroy', $reservation))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_un_utilisateur_normal_ne_peut_pas_annuler_celle_d_un_autre(): void
    {
        Mail::fake();
        $reservation = $this->reservationDe(User::factory()->create());
        $intrus = User::factory()->create(['is_admin' => false]);

        $this->actingAs($intrus)
            ->delete(route('admin.reservations.destroy', $reservation))
            ->assertForbidden();

        $this->assertDatabaseCount('reservations', 1);
        Mail::assertNothingSent();
    }

    public function test_l_admin_voit_la_liste_des_reservations(): void
    {
        $demandeur = User::factory()->create(['email' => 'demandeur@example.com']);
        $this->reservationDe($demandeur);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->get(route('admin.reservations.index'))
            ->assertOk()
            ->assertSee('demandeur@example.com');
    }

    public function test_l_admin_annule_et_le_demandeur_recoit_un_mail(): void
    {
        Mail::fake();
        $demandeur = User::factory()->create(['email' => 'demandeur@example.com']);
        $reservation = $this->reservationDe($demandeur);
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->delete(route('admin.reservations.destroy', $reservation), [
                'motif' => 'Salle indisponible',
            ])
            ->assertRedirect();

        $this->assertDatabaseMissing('reservations', ['id' => $reservation->id]);

        Mail::assertSent(ReservationAnnulee::class, function (ReservationAnnulee $mail) use ($demandeur) {
            return $mail->hasTo($demandeur->email)
                && $mail->motif === 'Salle indisponible';
        });
    }

    public function test_le_motif_est_facultatif(): void
    {
        Mail::fake();
        $reservation = $this->reservationDe(User::factory()->create());
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->delete(route('admin.reservations.destroy', $reservation))
            ->assertRedirect();

        $this->assertDatabaseCount('reservations', 0);

        Mail::assertSent(ReservationAnnulee::class, fn (ReservationAnnulee $mail) => $mail->motif === null);
    }
}
