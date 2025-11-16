<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanyVersion;
use Illuminate\Database\Seeder;

class CompanyVersionSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::limit(10)->get();

        if ($companies->isEmpty()) {
            $this->command->warn('No companies found. Run CompanySeeder first.');
            return;
        }

        foreach ($companies as $company) {

            CompanyVersion::create([
                'company_id' => $company->id,
                'version'    => 1,
                'name'       => $company->name,
                'edrpou'     => $company->edrpou,
                'address'    => $company->address,
            ]);

            for ($v = 2; $v <= 3; $v++) {
                CompanyVersion::factory()->create([
                    'company_id' => $company->id,
                    'version'    => $v,
                    'edrpou'     => $company->edrpou,
                ]);
            }
        }
    }
}
