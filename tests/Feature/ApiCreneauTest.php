<?php

namespace Tests\Feature;

use App\Models\Creneau;
use App\Models\Reservation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiCreneauTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_api_liste_les_creneaux_en_json(): void
    {
        Creneau::create([
            'jour' => now()->addDay()->toDateString(),
            'debut' => '09:00',
            'fin' => '10:00',
        ]);

        $reponse = $this->getJson('/api/creneaux');

        $reponse->assertOk()
            ->assertJsonPath('data.0.debut', '09:00')
            ->assertJsonPath('data.0.disponible', true);
    }

    public function test_un_creneau_reserve_n_est_plus_disponible(): void
    {
        $creneau = Creneau::create([
            'jour' => now()->addDay()->toDateString(),
            'debut' => '09:00',
            'fin' => '10:00',
        ]);

        Reservation::create([
            'user_id' => User::factory()->create()->id,
            'creneau_id' => $creneau->id,
        ]);

        $this->getJson('/api/creneaux')
            ->assertOk()
            ->assertJsonPath('data.0.disponible', false);
    }
}
