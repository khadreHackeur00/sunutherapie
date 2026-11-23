<?php

namespace Tests\Feature;

use App\Models\Etudiant;
use App\Models\Evaluation;
use App\Models\Psychologue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SuppressionCompteTest extends TestCase
{
    use RefreshDatabase;

    private function etudiant(): User
    {
        $u = User::factory()->create(['role' => 'etudiant', 'statut' => 'actif', 'password' => Hash::make('secret-123')]);
        Etudiant::create(['user_id' => $u->id, 'numero_carte_etudiant' => 'T-'.$u->id,
            'universite' => 'UCAD', 'faculte' => 'Lettres', 'niveau' => 'L1']);
        return $u;
    }

    public function test_etudiant_supprime_son_compte_et_ses_donnees(): void
    {
        $u = $this->etudiant();
        Evaluation::create(['user_id' => $u->id, 'type' => 'gad7', 'reponses' => [0,0,0,0,0,0,0],
            'score' => 0, 'severite' => 'minimale', 'risque' => false, 'niveau_propose' => 1]);
        $token = $u->createToken('t')->plainTextToken;

        $this->withToken($token)->deleteJson('/api/compte', ['password' => 'secret-123'])->assertOk();

        $this->assertDatabaseMissing('users', ['id' => $u->id]);
        $this->assertDatabaseMissing('etudiants', ['user_id' => $u->id]);
        $this->assertDatabaseMissing('evaluations', ['user_id' => $u->id]);
        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_mauvais_mot_de_passe_refuse(): void
    {
        $u = $this->etudiant();
        $token = $u->createToken('t')->plainTextToken;
        $this->withToken($token)->deleteJson('/api/compte', ['password' => 'faux'])->assertStatus(422);
        $this->assertDatabaseHas('users', ['id' => $u->id]);
    }

    public function test_psychologue_ne_peut_pas_se_supprimer_seul(): void
    {
        $u = User::factory()->create(['role' => 'psychologue', 'statut' => 'actif', 'password' => Hash::make('secret-123')]);
        Psychologue::create(['user_id' => $u->id, 'numero_ordre' => 'P-'.$u->id]);
        $token = $u->createToken('t')->plainTextToken;
        $this->withToken($token)->deleteJson('/api/compte', ['password' => 'secret-123'])->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $u->id]);
    }
}
