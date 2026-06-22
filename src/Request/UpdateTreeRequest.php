<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Request;

final readonly class UpdateTreeRequest
{
    /**
     * @param array<string, mixed>|null $config
     */
    public function __construct(
        private ?string $name = null,
        private ?array $config = null,
        private ?bool $isActive = null,
        private ?bool $isDefault = null,
    ) {
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->name !== null) {
            $data['name'] = $this->name;
        }

        if ($this->config !== null) {
            $data['config'] = $this->config;
        }

        if ($this->isActive !== null) {
            $data['is_active'] = $this->isActive;
        }

        if ($this->isDefault !== null) {
            $data['is_default'] = $this->isDefault;
        }

        return $data;
    }
}
