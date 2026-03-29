<?php

namespace App\Services;

use App\Repositories\MockRepository;

class SaleService
{
    public function __construct(private MockRepository $repository) {}

    public function list(): array
    {
        return $this->repository->all('sales');
    }

    public function details(): array
    {
        return $this->repository->all('sale_details');
    }
}
