<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class ScoringInputField
{
    public function __construct(
        private string $name,
        private bool $required,
        private ?string $description,
        private ?string $format,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            required: (bool) ($data['required'] ?? false),
            description: isset($data['description']) ? (string) $data['description'] : null,
            format: isset($data['format']) ? (string) $data['format'] : null,
        );
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function isRequired(): bool
    {
        return $this->required;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getFormat(): ?string
    {
        return $this->format;
    }
}
