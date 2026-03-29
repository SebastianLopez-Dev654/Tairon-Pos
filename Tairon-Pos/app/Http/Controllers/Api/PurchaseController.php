<?php

namespace App\Http\Controllers\Api;

use App\Services\PurchaseService;

class PurchaseController
{
    public function __construct(private PurchaseService $service) {}

    public function index(): array
    {
        return [
            'suppliers' => $this->service->suppliers(),
            'purchases' => $this->service->purchases(),
            'details' => $this->service->details(),
        ];
    }
}
