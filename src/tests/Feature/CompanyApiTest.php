<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanyVersion;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyApiTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function it_creates_company_and_first_version(): void
    {
        $payload = [
            'name'    => 'TestCo',
            'edrpou'  => '12345678',
            'address' => 'Kyiv',
        ];

        $response = $this->postJson('/api/company', $payload);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'created',
            ]);

        $this->assertDatabaseHas('companies', [
            'name'   => 'TestCo',
            'edrpou' => '12345678',
        ]);

        $this->assertDatabaseHas('company_versions', [
            'version' => 1,
            'edrpou'  => '12345678',
        ]);
    }

    #[Test]
    public function it_detects_duplicate_when_no_changes(): void
    {
        $company = Company::factory()->create([
            'name'    => 'OldCo',
            'edrpou'  => '99999999',
            'address' => 'Kyiv',
        ]);

        CompanyVersion::factory()->create([
            'company_id' => $company->id,
            'version'    => 1,
            'name'       => 'OldCo',
            'edrpou'     => '99999999',
            'address'    => 'Kyiv',
        ]);

        $response = $this->postJson('/api/company', [
            'name'    => 'OldCo',
            'edrpou'  => '99999999',
            'address' => 'Kyiv',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status'     => 'duplicate',
                'company_id' => $company->id,
            ]);

        $this->assertDatabaseMissing('company_versions', [
            'company_id' => $company->id,
            'version'    => 2,
        ]);
    }
}
