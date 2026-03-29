<?php

namespace App\Http\Controllers\Api;

use App\Services\CashService;

class CashController
{
    public function __construct(private CashService $service) {}

    public function index(): array
    {
        return [
            'sessions' => $this->service->sessions(),
            'movements' => $this->service->movements(),
        ];
    }
}
