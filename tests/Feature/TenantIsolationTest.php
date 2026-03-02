<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Project;
use App\Models\User;
use App\Tenant\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_isolation_is_enforced(): void
    {
        // Create two companies
        $companyA = Company::create(['name' => 'Company A']);
        $companyB = Company::create(['name' => 'Company B']);

        // Create a user for Company A
        $userA = User::create([
            'name' => 'User A',
            'email' => 'userA@example.com',
            'password' => bcrypt('password'),
            'company_id' => $companyA->id,
        ]);

        // Create projects for both companies directly in the database
        // We set the context manually to create them
        app(TenantContext::class)->setCompanyId($companyA->id);
        Project::create(['name' => 'Project A']);
        
        app(TenantContext::class)->setCompanyId($companyB->id);
        Project::create(['name' => 'Project B']);

        // Clear context to simulate a fresh request
        app(TenantContext::class)->setCompanyId(0);

        // Log in as User A
        $this->actingAs($userA);

        // Call GET /api/projects
        $response = $this->getJson('/api/projects');

        // Assert response is successful
        $response->assertStatus(200);

        // Assert Company A's project is in the response
        $response->assertJsonFragment(['name' => 'Project A']);

        // Assert Company B's project is NOT in the response
        $response->assertJsonMissing(['name' => 'Project B']);
        
        // Also assert the count is correct
        $response->assertJsonCount(1);
    }

    public function test_automatic_company_id_assignment(): void
    {
        // Create a company and a user
        $company = Company::create(['name' => 'Test Company']);
        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
        ]);

        $this->actingAs($user);

        // Middleware would set this in a real request, so we simulate it here
        app(TenantContext::class)->setCompanyId($company->id);

        $project = Project::create(['name' => 'New Project']);

        $this->assertEquals($company->id, $project->company_id);
    }
}
