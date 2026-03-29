<?php

namespace App\Http\Controllers\Api;

use App\Services\SaleService;

class SaleController
{
    public function __construct(private SaleService $service) {}

    public function index(): array
    {
        return [
            'sales' => $this->service->list(),
            'details' => $this->service->details(),
        ];
    }
}
