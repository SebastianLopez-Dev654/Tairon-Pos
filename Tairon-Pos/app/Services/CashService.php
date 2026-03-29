<?php

namespace App\Services;

use App\Repositories\MockRepository;

class CashService
{
    public function __construct(private MockRepository $repository) {}

    public function sessions(): array
    {
        return $this->repository->all('cash_sessions');
    }

    public function movements(): array
    {
        return $this->repository->all('cash_movements');
    }
}
