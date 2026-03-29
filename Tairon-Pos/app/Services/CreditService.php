<?php

namespace App\Services;

use App\Repositories\MockRepository;

class CreditService
{
    public function __construct(private MockRepository $repository) {}

    public function list(): array
    {
        return $this->repository->all('credits');
    }

    public function payments(): array
    {
        return $this->repository->all('payments');
    }
}
