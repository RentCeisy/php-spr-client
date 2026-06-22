<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

/**
 * @template T
 */
final readonly class PaginatedResponse
{
    /**
     * @param array<int, T> $items
     */
    public function __construct(
        private array $items,
        private int $total,
    ) {
    }

    /**
     * @template U
     * @param array<string, mixed> $data
     * @param callable(array<string, mixed>): U $factory
     * @return self<U>
     */
    public static function fromArray(array $data, callable $factory): self
    {
        $items = [];
        foreach ($data['items'] ?? [] as $item) {
            if (is_array($item)) {
                $items[] = $factory($item);
            }
        }

        return new self(
            items: $items,
            total: (int) ($data['total'] ?? 0),
        );
    }

    /**
     * @return array<int, T>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getTotal(): int
    {
        return $this->total;
    }
}
