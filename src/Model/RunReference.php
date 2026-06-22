<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class RunReference
{
    public function __construct(
        private string $runUuid,
        private string $status,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            runUuid: (string) ($data['run_uuid'] ?? ''),
            status: (string) ($data['status'] ?? ''),
        );
    }

    public function getRunUuid(): string
    {
        return $this->runUuid;
    }

    public function getStatus(): string
    {
        return $this->status;
    }
}
