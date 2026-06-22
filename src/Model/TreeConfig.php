<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class TreeConfig implements \JsonSerializable
{
    /**
     * @param array<int, TreeNode> $nodes
     * @param array<int, TreeEdge> $edges
     */
    public function __construct(
        private array $nodes,
        private array $edges,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $nodes = [];
        foreach ($data['nodes'] ?? [] as $node) {
            if (is_array($node)) {
                $nodes[] = TreeNode::fromArray($node);
            }
        }

        $edges = [];
        foreach ($data['edges'] ?? [] as $edge) {
            if (is_array($edge)) {
                $edges[] = TreeEdge::fromArray($edge);
            }
        }

        return new self($nodes, $edges);
    }

    /**
     * @return array<int, TreeNode>
     */
    public function getNodes(): array
    {
        return $this->nodes;
    }

    /**
     * @return array<int, TreeEdge>
     */
    public function getEdges(): array
    {
        return $this->edges;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'nodes' => array_map(
                static fn (TreeNode $node): array => $node->toArray(),
                $this->nodes,
            ),
            'edges' => array_map(
                static fn (TreeEdge $edge): array => $edge->toArray(),
                $this->edges,
            ),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
