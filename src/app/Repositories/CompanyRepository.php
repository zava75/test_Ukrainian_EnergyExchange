<?php

declare(strict_types=1);

namespace App\Repositories;

use App\Models\Company;

class CompanyRepository
{
    public function findByEdrpou(string $edrpou): ?Company
    {
        return Company::query()->where('edrpou', $edrpou)->first();
    }

    public function create(array $data): Company
    {
        return Company::query()->create($data);
    }

    public function update(Company $company, array $data): Company
    {
        $company->update($data);

        return $company;
    }
}
