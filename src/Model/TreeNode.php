<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class TreeNode implements \JsonSerializable
{
    /**
     * @param array<string, string> $configSchema
     */
    public function __construct(
        private string $id,
        private string $type,
        private ?string $code,
        private array $configSchema,
        private ?Position $position,
        private ?string $nextPass,
        private ?string $nextFail,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $configSchema = [];
        if (isset($data['config_schema']) && is_array($data['config_schema'])) {
            foreach ($data['config_schema'] as $key => $value) {
                $configSchema[(string) $key] = (string) $value;
            }
        }

        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            code: isset($data['code']) ? (string) $data['code'] : null,
            configSchema: $configSchema,
            position: isset($data['position']) && is_array($data['position']) ? Position::fromArray($data['position']) : null,
            nextPass: isset($data['next_pass']) ? (string) $data['next_pass'] : null,
            nextFail: isset($data['next_fail']) ? (string) $data['next_fail'] : null,
        );
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getCode(): ?string
    {
        return $this->code;
    }

    /**
     * @return array<string, string>
     */
    public function getConfigSchema(): array
    {
        return $this->configSchema;
    }

    public function getPosition(): ?Position
    {
        return $this->position;
    }

    public function getNextPass(): ?string
    {
        return $this->nextPass;
    }

    public function getNextFail(): ?string
    {
        return $this->nextFail;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'code' => $this->code,
            'config_schema' => $this->configSchema,
            'position' => $this->position?->toArray(),
            'next_pass' => $this->nextPass,
            'next_fail' => $this->nextFail,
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
