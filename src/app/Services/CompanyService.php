<?php

declare(strict_types=1);

namespace App\Services;

use App\Models\Company;
use App\Repositories\CompanyRepository;
use Illuminate\Http\JsonResponse;

class CompanyService
{
    public function __construct(
        private CompanyRepository $companies,
    ) {}

    public function store(array $data): array
    {
        $company = $this->companies->findByEdrpou($data['edrpou']);

        return $company
            ? $this->updateCompanyIfNeeded($company, $data)
            : $this->createCompany($data);
    }

    private function createCompany(array $data): array
    {
        $company = $this->companies->create($data);

        $version = $company->createVersion($data);

        return [
            'status'     => 'created',
            'company_id' => $company->id,
            'version'    => $version->version,
        ];
    }

    private function updateCompanyIfNeeded(Company $company, array $data): array
    {
        if (
            $company->name === $data['name'] &&
            $company->address === $data['address']
        ) {
            return [
                'status'     => 'duplicate',
                'company_id' => $company->id,
                'version'    => (int) $company->versions()->max('version'),
            ];
        }

        $this->companies->update($company, $data);

        // пишем версию
        $version = $company->createVersion($data);

        return [
            'status'     => 'updated',
            'company_id' => $company->id,
            'version'    => $version->version,
        ];
    }

    public function getVersionsByEdrpou(string $edrpou): JsonResponse
    {
        $company = $this->companies->findByEdrpou($edrpou);

        if (! $company) {
            return $this->jsonError('Company not found', 404);
        }

        return response()->json([
            'company_id' => $company->id,
            'versions'   => $company->versions()->orderBy('version')->get(),
        ]);
    }

    private function jsonError(string $message, int $code): JsonResponse
    {
        return response()->json([
            'error'   => true,
            'message' => $message,
        ], $code);
    }
}
