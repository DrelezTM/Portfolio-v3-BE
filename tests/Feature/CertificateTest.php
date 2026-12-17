<?php

namespace Tests\Feature;

use App\Models\Certificate;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\CreatesTestUsers;
use Tests\TestCase;

class CertificateTest extends TestCase
{
    use RefreshDatabase, CreatesTestUsers;

    public function test_index(): void
    {
        Certificate::create([
            'title' => 'Web Dev Cert',
            'type' => 'training',
            'issuer' => 'Academy',
            'date' => '2025-01-01',
        ]);

        $this->getJson('/api/v1/certificates')
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get all certificates success')
            ->assertJsonCount(1, 'certificates.data');
    }

    public function test_store(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'cert_store'));

        $this->postJson('/api/v1/certificates', [
            'title' => 'Hackathon Winner',
            'type' => 'competition',
            'issuer' => 'TechFest',
            'date' => '2025-10-10',
        ])
            ->assertStatus(201)
            ->assertJsonPath('message', 'Create certificate success')
            ->assertJsonPath('certificate.title', 'Hackathon Winner');
    }

    public function test_show(): void
    {
        $cert = Certificate::create([
            'title' => 'Show Cert',
            'type' => 'training',
            'issuer' => 'Academy',
            'date' => '2025-01-01',
        ]);

        $this->getJson("/api/v1/certificates/{$cert->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Get certificate success')
            ->assertJsonPath('certificate.title', 'Show Cert');
    }

    public function test_update(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'cert_upd'));
        $cert = Certificate::create([
            'title' => 'Old Cert',
            'type' => 'training',
            'issuer' => 'Academy',
            'date' => '2025-01-01',
        ]);

        $this->putJson("/api/v1/certificates/{$cert->id}", [
            'title' => 'Updated Cert',
            'type' => 'competition',
            'issuer' => 'Org',
            'date' => '2025-05-01',
        ])
            ->assertStatus(200)
            ->assertJsonPath('message', 'Update certificate success')
            ->assertJsonPath('certificate.title', 'Updated Cert');
    }

    public function test_destroy(): void
    {
        Sanctum::actingAs($this->createUser('admin', 'cert_del'));
        $cert = Certificate::create([
            'title' => 'Temp Cert',
            'type' => 'training',
            'issuer' => 'Academy',
            'date' => '2025-01-01',
        ]);

        $this->deleteJson("/api/v1/certificates/{$cert->id}")
            ->assertStatus(200)
            ->assertJsonPath('message', 'Delete certificate success');
    }
}
