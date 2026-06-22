<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class Position implements \JsonSerializable
{
    public function __construct(
        private float $x,
        private float $y,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            x: (float) ($data['x'] ?? 0.0),
            y: (float) ($data['y'] ?? 0.0),
        );
    }

    public function getX(): float
    {
        return $this->x;
    }

    public function getY(): float
    {
        return $this->y;
    }

    /**
     * @return array<string, float>
     */
    public function toArray(): array
    {
        return [
            'x' => $this->x,
            'y' => $this->y,
        ];
    }

    /**
     * @return array<string, float>
     */
    public function jsonSerialize(): array
    {
        return $this->toArray();
    }
}
