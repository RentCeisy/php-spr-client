<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class RunStatusNode
{
    public function __construct(
        private string $nodeId,
        private string $nodeCode,
        private string $status,
        private int $executionTimeMs,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nodeId: (string) ($data['node_id'] ?? ''),
            nodeCode: (string) ($data['node_code'] ?? ''),
            status: (string) ($data['status'] ?? ''),
            executionTimeMs: (int) ($data['execution_time_ms'] ?? 0),
        );
    }

    public function getNodeId(): string
    {
        return $this->nodeId;
    }

    public function getNodeCode(): string
    {
        return $this->nodeCode;
    }

    public function getStatus(): string
    {
        return $this->status;
    }

    public function getExecutionTimeMs(): int
    {
        return $this->executionTimeMs;
    }
}
