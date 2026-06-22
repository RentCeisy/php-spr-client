<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Request;

final class EvaluateRequest
{
    /**
     * @var array<string, mixed>
     */
    private array $context = [];

    public function __construct(
        private readonly ?int $customerId = null,
        private readonly ?string $applicationId = null,
    ) {
    }

    public function addContextField(string $name, mixed $value): self
    {
        $this->context[$name] = $value;

        return $this;
    }

    /**
     * @param array<string, mixed> $context
     */
    public function setContext(array $context): self
    {
        $this->context = $context;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        $data = [];

        if ($this->customerId !== null) {
            $data['customer_id'] = $this->customerId;
        }

        if ($this->applicationId !== null) {
            $data['application_id'] = $this->applicationId;
        }

        if ($this->context !== []) {
            $data['context'] = $this->context;
        }

        return $data;
    }
}
