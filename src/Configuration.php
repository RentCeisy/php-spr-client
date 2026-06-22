<?php

declare(strict_types=1);

namespace SaasCb\SprClient;

use InvalidArgumentException;

final class Configuration
{
    private string $baseUrl;
    private ?string $apiKey;
    private float $timeout;

    public function __construct(
        string $baseUrl,
        ?string $apiKey = null,
        float $timeout = 30.0,
    ) {
        $baseUrl = rtrim($baseUrl, '/');

        if ($baseUrl === '' || !str_starts_with($baseUrl, 'http')) {
            throw new InvalidArgumentException('Base URL must be a valid HTTP(S) URL');
        }

        if ($timeout <= 0) {
            throw new InvalidArgumentException('Timeout must be greater than 0');
        }

        $this->baseUrl = $baseUrl;
        $this->apiKey = $apiKey;
        $this->timeout = $timeout;
    }

    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    public function getApiKey(): string
    {
        if ($this->apiKey === null) {
            throw new \RuntimeException('API key is not configured');
        }

        return $this->apiKey;
    }

    public function hasApiKey(): bool
    {
        return $this->apiKey !== null && $this->apiKey !== '';
    }

    public function getTimeout(): float
    {
        return $this->timeout;
    }
}
