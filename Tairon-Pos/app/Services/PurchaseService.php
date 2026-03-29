<?php

namespace App\Services;

use App\Repositories\MockRepository;

class PurchaseService
{
    public function __construct(private MockRepository $repository) {}

    public function purchases(): array
    {
        return $this->repository->all('purchases');
    }

    public function details(): array
    {
        return $this->repository->all('purchase_details');
    }

    public function suppliers(): array
    {
        return $this->repository->all('suppliers');
    }
}
