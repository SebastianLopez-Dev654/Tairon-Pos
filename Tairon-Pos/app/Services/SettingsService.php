<?php

namespace App\Services;

use App\Repositories\MockRepository;

class SettingsService
{
    public function __construct(private MockRepository $repository) {}

    public function list(): array
    {
        return $this->repository->all('settings');
    }
}
