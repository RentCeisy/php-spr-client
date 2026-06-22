<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class TreeListData implements \JsonSerializable
{
    /**
     * @param array<int, Tree> $items
     */
    public function __construct(
        private array $items,
        private int $count,
        private int $total,
        private int $page,
        private ?string $sort,
        private ?string $order,
        private int $limit,
    ) {
    }

    /**
     * @return array<int, Tree>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getCount(): int
    {
        return $this->count;
    }

    public function getTotal(): int
    {
        return $this->total;
    }

    public function getPage(): int
    {
        return $this->page;
    }

    public function getSort(): ?string
    {
        return $this->sort;
    }

    public function getOrder(): ?string
    {
        return $this->order;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'data' => array_map(
                static fn (Tree $tree): array => $tree->toArray(),
                $this->items,
            ),
            'count' => $this->count,
            'total' => $this->total,
            'page' => $this->page,
            'sort' => $this->sort,
            'order' => $this->order,
            'limit' => $this->limit,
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
