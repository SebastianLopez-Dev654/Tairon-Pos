<?php

namespace App\Services;

use App\Repositories\MockRepository;

class InventoryService
{
    public function __construct(private MockRepository $repository) {}

    public function list(): array
    {
        return $this->repository->all('inventories');
    }

    public function movements(): array
    {
        return $this->repository->all('inventory_movements');
    }
}
