<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class ScoringInput
{
    /**
     * @param array<int, ScoringInputField> $inputFields
     */
    public function __construct(
        private string $code,
        private array $inputFields,
    ) {
    }

    public static function fromArray(array $data): self
    {
        $fields = [];
        foreach ($data['input_fields'] ?? [] as $field) {
            if (is_array($field)) {
                $fields[] = ScoringInputField::fromArray($field);
            }
        }

        return new self(
            code: (string) ($data['code'] ?? ''),
            inputFields: $fields,
        );
    }

    public function getCode(): string
    {
        return $this->code;
    }

    /**
     * @return array<int, ScoringInputField>
     */
    public function getInputFields(): array
    {
        return $this->inputFields;
    }
}
