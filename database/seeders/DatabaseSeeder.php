<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Tenant\TenantContext;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Company Alpha
        $companyA = Company::create(['name' => 'Company Alpha']);
        $userA = User::create([
            'name' => 'Alpha Admin',
            'email' => 'admin@companya.com',
            'password' => Hash::make('password'),
            'company_id' => $companyA->id,
        ]);

        // Manually set context for seeding
        app(TenantContext::class)->setCompanyId($companyA->id);
        
        $projectA1 = Project::create(['name' => 'Alpha CRM']);
        $projectA2 = Project::create(['name' => 'Alpha API']);
        
        Task::create(['name' => 'Design Alpha UI', 'project_id' => $projectA1->id]);
        Task::create(['name' => 'Setup Alpha DB', 'project_id' => $projectA1->id]);
        Task::create(['name' => 'Implement Alpha Auth', 'project_id' => $projectA2->id]);

        // Reset context
        app(TenantContext::class)->setCompanyId(0);

        // Company Beta
        $companyB = Company::create(['name' => 'Company Beta']);
        $userB = User::create([
            'name' => 'Beta Admin',
            'email' => 'admin@companyb.com',
            'password' => Hash::make('password'),
            'company_id' => $companyB->id,
        ]);

        // Manually set context for seeding
        app(TenantContext::class)->setCompanyId($companyB->id);

        $projectB1 = Project::create(['name' => 'Beta Mobile App']);
        
        Task::create(['name' => 'Beta Splash Screen', 'project_id' => $projectB1->id]);
        Task::create(['name' => 'Beta Push Notifications', 'project_id' => $projectB1->id]);
        
        // Final clear
        app(TenantContext::class)->setCompanyId(0);
    }
}
