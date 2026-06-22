<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class RunResultNode
{
    public function __construct(
        private string $nodeId,
        private string $nodeCode,
        private bool $passed,
        private int $score,
        private int $executionTimeMs,
        private ?string $finalStatus,
        private ?string $rejectionReason,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            nodeId: (string) ($data['node_id'] ?? ''),
            nodeCode: (string) ($data['node_code'] ?? ''),
            passed: (bool) ($data['passed'] ?? false),
            score: (int) ($data['score'] ?? 0),
            executionTimeMs: (int) ($data['execution_time_ms'] ?? 0),
            finalStatus: isset($data['final_status']) ? (string) $data['final_status'] : null,
            rejectionReason: isset($data['rejection_reason']) ? (string) $data['rejection_reason'] : null,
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

    public function isPassed(): bool
    {
        return $this->passed;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function getExecutionTimeMs(): int
    {
        return $this->executionTimeMs;
    }

    public function getFinalStatus(): ?string
    {
        return $this->finalStatus;
    }

    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }
}
