<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class Tree implements \JsonSerializable
{
    public function __construct(
        private string $uuid,
        private string $name,
        private TreeConfig $config,
        private bool $isActive,
        private bool $isDefault,
        private ?string $createdBy,
        private ?string $activatedAt,
        private ?string $createdAt,
        private ?string $updatedAt,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            uuid: (string) ($data['uuid'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            config: TreeConfig::fromArray($data['config'] ?? []),
            isActive: (bool) ($data['is_active'] ?? false),
            isDefault: (bool) ($data['is_default'] ?? false),
            createdBy: isset($data['created_by']) ? (string) $data['created_by'] : null,
            activatedAt: isset($data['activated_at']) ? (string) $data['activated_at'] : null,
            createdAt: isset($data['created_at']) ? (string) $data['created_at'] : null,
            updatedAt: isset($data['updated_at']) ? (string) $data['updated_at'] : null,
        );
    }

    public function getUuid(): string
    {
        return $this->uuid;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getConfig(): TreeConfig
    {
        return $this->config;
    }

    public function isActive(): bool
    {
        return $this->isActive;
    }

    public function isDefault(): bool
    {
        return $this->isDefault;
    }

    public function getCreatedBy(): ?string
    {
        return $this->createdBy;
    }

    public function getActivatedAt(): ?string
    {
        return $this->activatedAt;
    }

    public function getCreatedAt(): ?string
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?string
    {
        return $this->updatedAt;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'uuid' => $this->uuid,
            'name' => $this->name,
            'config' => $this->config->toArray(),
            'is_active' => $this->isActive,
            'is_default' => $this->isDefault,
            'created_by' => $this->createdBy,
            'activated_at' => $this->activatedAt,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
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
