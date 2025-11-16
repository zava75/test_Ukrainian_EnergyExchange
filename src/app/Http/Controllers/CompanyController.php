<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreCompanyRequest;
use App\Services\CompanyService;
use Illuminate\Http\JsonResponse;

class CompanyController extends Controller
{
    public function __construct(
        private CompanyService $service,
    ) {}

    public function store(StoreCompanyRequest $request): JsonResponse
    {
        $data = $request->validated();

        return response()->json(
            $this->service->store($data)
        );
    }

    public function versions(string $edrpou): JsonResponse
    {
        return response()->json(
            $this->service->getVersionsByEdrpou($edrpou)
        );
    }
}
