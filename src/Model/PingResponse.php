<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class PingResponse
{
    public function __construct(
        private string $status,
        private bool $spr,
        private ?string $error = null,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            status: (string) ($data['status'] ?? 'unknown'),
            spr: (bool) ($data['spr'] ?? false),
            error: isset($data['error']) ? (string) $data['error'] : null,
        );
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function isSpr(): bool
    {
        return $this->spr;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
