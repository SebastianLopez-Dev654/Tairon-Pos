<?php

namespace App\Http\Controllers\Api;

use App\Services\CreditService;

class CreditController
{
    public function __construct(private CreditService $service) {}

    public function index(): array
    {
        return [
            'credits' => $this->service->list(),
            'payments' => $this->service->payments(),
        ];
    }
}
