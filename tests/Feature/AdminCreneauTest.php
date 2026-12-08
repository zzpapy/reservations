<?php

namespace Tests\Feature;

use App\Models\Creneau;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCreneauTest extends TestCase
{
    use RefreshDatabase;

    private function creneau(string $debut = '09:00', string $fin = '10:00'): Creneau
    {
        return Creneau::create([
            'jour' => now()->addDay()->toDateString(),
            'debut' => $debut,
            'fin' => $fin,
        ]);
    }

    public function test_un_visiteur_est_redirige_vers_la_connexion(): void
    {
        $this->get('/admin/creneaux')->assertRedirect(route('login'));
    }

    public function test_un_utilisateur_non_admin_recoit_une_403(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get('/admin/creneaux')->assertForbidden();
    }

    public function test_un_admin_voit_la_page(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->get('/admin/creneaux')->assertOk();
    }

    public function test_un_admin_cree_un_creneau(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post('/admin/creneaux', [
            'jour' => now()->addDay()->toDateString(),
            'debut' => '09:00',
            'fin' => '10:00',
        ])->assertSessionHas('succes');

        $this->assertDatabaseCount('creneaux', 1);
    }

    public function test_un_non_admin_ne_peut_pas_creer_de_creneau(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post('/admin/creneaux', [
            'jour' => now()->addDay()->toDateString(),
            'debut' => '09:00',
            'fin' => '10:00',
        ])->assertForbidden();

        $this->assertDatabaseCount('creneaux', 0);
    }

    public function test_un_creneau_qui_chevauche_est_refuse(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $this->creneau('09:00', '10:00');

        $this->actingAs($admin)->post('/admin/creneaux', [
            'jour' => now()->addDay()->toDateString(),
            'debut' => '09:30',
            'fin' => '10:30',
        ])->assertSessionHasErrors('creneau');

        $this->assertDatabaseCount('creneaux', 1);
    }

    public function test_la_fin_doit_etre_apres_le_debut(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post('/admin/creneaux', [
            'jour' => now()->addDay()->toDateString(),
            'debut' => '10:00',
            'fin' => '09:00',
        ])->assertSessionHasErrors('fin');
    }

    public function test_un_admin_supprime_un_creneau_libre(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $creneau = $this->creneau();

        $this->actingAs($admin)->delete("/admin/creneaux/{$creneau->id}")
            ->assertSessionHas('succes');

        $this->assertDatabaseCount('creneaux', 0);
    }

    public function test_un_creneau_reserve_ne_peut_pas_etre_supprime(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $creneau = $this->creneau();
        Reservation::create(['user_id' => User::factory()->create()->id, 'creneau_id' => $creneau->id]);

        $this->actingAs($admin)->delete("/admin/creneaux/{$creneau->id}")
            ->assertSessionHasErrors('creneau');

        $this->assertDatabaseCount('creneaux', 1);
        $this->assertDatabaseCount('reservations', 1);
    }
}
