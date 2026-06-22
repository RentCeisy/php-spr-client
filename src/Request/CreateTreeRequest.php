<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Request;

final readonly class CreateTreeRequest
{
    /**
     * @param array<string, mixed> $config
     */
    public function __construct(
        private string $name,
        private array $config,
        private bool $isActive = true,
        private bool $isDefault = false,
        private ?string $createdBy = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [
            'name' => $this->name,
            'config' => $this->config,
            'is_active' => $this->isActive,
            'is_default' => $this->isDefault,
        ];

        if ($this->createdBy !== null) {
            $data['created_by'] = $this->createdBy;
        }

        return $data;
    }
}
