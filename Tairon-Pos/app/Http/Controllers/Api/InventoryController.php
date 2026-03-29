<?php

namespace App\Http\Controllers\Api;

use App\Services\InventoryService;

class InventoryController
{
    public function __construct(private InventoryService $service) {}

    public function index(): array
    {
        return [
            'inventories' => $this->service->list(),
            'movements' => $this->service->movements(),
        ];
    }
}
