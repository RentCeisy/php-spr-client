<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class TreeListResponse implements \JsonSerializable
{
    public function __construct(
        private int $code,
        private string $message,
        private TreeListData $data,
    ) {
    }

    public function getCode(): int
    {
        return $this->code;
    }

    public function getMessage(): string
    {
        return $this->message;
    }

    public function getData(): TreeListData
    {
        return $this->data;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'message' => $this->message,
            'data' => $this->data->toArray(),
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
