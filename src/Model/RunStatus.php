<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class RunStatus
{
    /**
     * @param array<int, RunStatusNode> $nodes
     */
    public function __construct(
        private string $runUuid,
        private string $status,
        private ?string $treeUuid,
        private ?string $startedAt,
        private ?string $finishedAt,
        private int $totalNodes,
        private int $completedNodes,
        private int $runningNodes,
        private array $nodes,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $nodes = [];
        foreach ($data['nodes'] ?? [] as $node) {
            if (is_array($node)) {
                $nodes[] = RunStatusNode::fromArray($node);
            }
        }

        return new self(
            runUuid: (string) ($data['run_uuid'] ?? ''),
            status: (string) ($data['status'] ?? ''),
            treeUuid: isset($data['tree_uuid']) ? (string) $data['tree_uuid'] : null,
            startedAt: isset($data['started_at']) ? (string) $data['started_at'] : null,
            finishedAt: isset($data['finished_at']) ? (string) $data['finished_at'] : null,
            totalNodes: (int) ($data['total_nodes'] ?? 0),
            completedNodes: (int) ($data['completed_nodes'] ?? 0),
            runningNodes: (int) ($data['running_nodes'] ?? 0),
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

    public function getTreeUuid(): ?string
    {
        return $this->treeUuid;
    }

    public function getStartedAt(): ?string
    {
        return $this->startedAt;
    }

    public function getFinishedAt(): ?string
    {
        return $this->finishedAt;
    }

    public function getTotalNodes(): int
    {
        return $this->totalNodes;
    }

    public function getCompletedNodes(): int
    {
        return $this->completedNodes;
    }

    public function getRunningNodes(): int
    {
        return $this->runningNodes;
    }

    /**
     * @return array<int, RunStatusNode>
     */
    public function getNodes(): array
    {
        return $this->nodes;
    }
}
