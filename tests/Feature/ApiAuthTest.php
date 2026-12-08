<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_utilisateur_obtient_un_token_avec_de_bons_identifiants(): void
    {
        $user = User::factory()->create(['password' => 'secret1234']);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'secret1234',
        ])
            ->assertOk()
            ->assertJsonStructure(['token']);
    }

    public function test_un_mauvais_mot_de_passe_est_refuse(): void
    {
        $user = User::factory()->create(['password' => 'secret1234']);

        $this->postJson('/api/login', [
            'email' => $user->email,
            'password' => 'mauvais',
        ])
            ->assertStatus(401)
            ->assertJsonPath('message', 'Identifiants invalides.');
    }

    public function test_le_login_exige_email_et_mot_de_passe(): void
    {
        $this->postJson('/api/login', [])
            ->assertStatus(422)
            ->assertJsonValidationErrors(['email', 'password']);
    }

    public function test_un_token_donne_acces_a_une_route_protegee(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test')->plainTextToken;

        $this->withToken($token)
            ->getJson('/api/user')
            ->assertOk()
            ->assertJsonPath('email', $user->email);
    }

    public function test_sans_token_la_route_protegee_renvoie_401(): void
    {
        $this->getJson('/api/user')->assertStatus(401);
    }
}
