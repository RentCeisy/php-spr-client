<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Tests;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use SaasCb\SprClient\Configuration;

final class ConfigurationTest extends TestCase
{
    public function testValidConfiguration(): void
    {
        $config = new Configuration('https://api.example.com/', 'secret-key', 10.0);

        self::assertSame('https://api.example.com', $config->getBaseUrl());
        self::assertSame('secret-key', $config->getApiKey());
        self::assertSame(10.0, $config->getTimeout());
        self::assertTrue($config->hasApiKey());
    }

    public function testBaseUrlWithoutTrailingSlash(): void
    {
        $config = new Configuration('https://api.example.com', 'secret-key');

        self::assertSame('https://api.example.com', $config->getBaseUrl());
    }

    public function testApiKeyIsOptionalForPing(): void
    {
        $config = new Configuration('https://api.example.com');

        self::assertFalse($config->hasApiKey());
    }

    public function testGetApiKeyThrowsWhenNotConfigured(): void
    {
        $config = new Configuration('https://api.example.com');

        $this->expectException(\RuntimeException::class);
        $config->getApiKey();
    }

    public function testInvalidBaseUrlThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Configuration('ftp://example.com', 'key');
    }

    public function testInvalidTimeoutThrows(): void
    {
        $this->expectException(InvalidArgumentException::class);
        new Configuration('https://api.example.com', 'key', 0.0);
    }
}
