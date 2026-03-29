<?php

namespace App\Http\Controllers\Api;

use App\Services\PosEngineService;

class DashboardController
{
    public function __construct(private PosEngineService $service) {}

    public function index(): array
    {
        return [
            'sales' => $this->service->saleSummary(),
            'credits' => $this->service->creditSummary(),
        ];
    }
}
