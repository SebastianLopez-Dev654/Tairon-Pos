<?php

namespace App\Http\Controllers\Api;

use App\Services\HistoryService;

class HistoryController
{
    public function __construct(private HistoryService $service) {}

    public function index(): array
    {
        return $this->service->list();
    }
}
