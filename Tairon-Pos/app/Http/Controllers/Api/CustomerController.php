<?php

namespace App\Http\Controllers\Api;

use App\Services\CustomerService;

class CustomerController
{
    public function __construct(private CustomerService $service) {}

    public function index(): array
    {
        return $this->service->list();
    }
}
