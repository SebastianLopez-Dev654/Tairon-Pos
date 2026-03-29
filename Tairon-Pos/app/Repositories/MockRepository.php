<?php

namespace App\Repositories;

class MockRepository
{
    public function __construct(private string $basePath) {}

    public function all(string $file): array
    {
        $path = rtrim($this->basePath, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . $file . '.json';
        if (!file_exists($path)) {
            return [];
        }

        $content = file_get_contents($path);
        return $content ? (json_decode($content, true) ?: []) : [];
    }
}
