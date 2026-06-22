<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class Scoring
{
    /**
     * @param array<int, string> $inputFields
     * @param array<int, string> $outputTypes
     * @param array<string, mixed>|null $configSchema
     */
    public function __construct(
        private string $code,
        private string $name,
        private ?string $description,
        private ?string $category,
        private array $inputFields,
        private array $outputTypes,
        private ?array $configSchema,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $configSchema = null;
        if (isset($data['config_schema']) && is_array($data['config_schema'])) {
            $configSchema = $data['config_schema'];
        }

        return new self(
            code: (string) ($data['code'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            description: isset($data['description']) ? (string) $data['description'] : null,
            category: isset($data['category']) ? (string) $data['category'] : null,
            inputFields: self::stringList($data['input_fields'] ?? []),
            outputTypes: self::stringList($data['output_types'] ?? []),
            configSchema: $configSchema,
        );
    }

    /**
     * @param array<array-key, mixed> $data
     * @return array<int, string>
     */
    private static function stringList(array $data): array
    {
        $result = [];
        foreach ($data as $value) {
            $result[] = (string) $value;
        }

        return $result;
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCategory(): ?string
    {
        return $this->category;
    }

    /**
     * @return array<int, string>
     */
    public function getInputFields(): array
    {
        return $this->inputFields;
    }

    /**
     * @return array<int, string>
     */
    public function getOutputTypes(): array
    {
        return $this->outputTypes;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getConfigSchema(): ?array
    {
        return $this->configSchema;
    }
}
