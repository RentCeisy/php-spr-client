<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class RunResult
{
    /**
     * @param array<int, RunResultNode> $nodes
     */
    public function __construct(
        private string $runUuid,
        private string $status,
        private bool $passed,
        private int $score,
        private ?string $finalStatus,
        private ?string $rejectionReason,
        private array $nodes,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $nodes = [];
        foreach ($data['nodes'] ?? [] as $node) {
            if (is_array($node)) {
                $nodes[] = RunResultNode::fromArray($node);
            }
        }

        return new self(
            runUuid: (string) ($data['run_uuid'] ?? ''),
            status: (string) ($data['status'] ?? ''),
            passed: (bool) ($data['passed'] ?? false),
            score: (int) ($data['score'] ?? 0),
            finalStatus: isset($data['final_status']) ? (string) $data['final_status'] : null,
            rejectionReason: isset($data['rejection_reason']) ? (string) $data['rejection_reason'] : null,
            nodes: $nodes,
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

    public function isPassed(): bool
    {
        return $this->passed;
    }

    public function getScore(): int
    {
        return $this->score;
    }

    public function getFinalStatus(): ?string
    {
        return $this->finalStatus;
    }

    public function getRejectionReason(): ?string
    {
        return $this->rejectionReason;
    }

    /**
     * @return array<int, RunResultNode>
     */
    public function getNodes(): array
    {
        return $this->nodes;
    }
}
