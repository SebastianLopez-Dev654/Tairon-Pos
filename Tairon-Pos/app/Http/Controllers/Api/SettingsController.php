<?php

namespace App\Http\Controllers\Api;

use App\Services\SettingsService;

class SettingsController
{
    public function __construct(private SettingsService $service) {}

    public function index(): array
    {
        return $this->service->list();
    }
}
