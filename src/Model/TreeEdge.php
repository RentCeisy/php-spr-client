<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Model;

final readonly class TreeEdge implements \JsonSerializable
{
    /**
     * @param array<string, string> $markerEnd
     * @param array<string, string> $style
     */
    public function __construct(
        private string $id,
        private string $type,
        private string $source,
        private string $target,
        private ?string $sourceHandle,
        private array $markerEnd,
        private array $style,
    ) {
    }

    public static function fromArray(array $data): self
    {
        return new self(
            id: (string) ($data['id'] ?? ''),
            type: (string) ($data['type'] ?? ''),
            source: (string) ($data['source'] ?? ''),
            target: (string) ($data['target'] ?? ''),
            sourceHandle: isset($data['source_handle']) ? (string) $data['source_handle'] : null,
            markerEnd: self::stringMap($data['marker_end'] ?? []),
            style: self::stringMap($data['style'] ?? []),
        );
    }

    /**
     * @param array<array-key, mixed> $data
     * @return array<string, string>
     */
    private static function stringMap(array $data): array
    {
        $result = [];
        foreach ($data as $key => $value) {
            $result[(string) $key] = (string) $value;
        }

        return $result;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getType(): string
    {
        return $this->type;
    }

    public function getSource(): string
    {
        return $this->source;
    }

    public function getTarget(): string
    {
        return $this->target;
    }

    public function getSourceHandle(): ?string
    {
        return $this->sourceHandle;
    }

    /**
     * @return array<string, string>
     */
    public function getMarkerEnd(): array
    {
        return $this->markerEnd;
    }

    /**
     * @return array<string, string>
     */
    public function getStyle(): array
    {
        return $this->style;
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'type' => $this->type,
            'source' => $this->source,
            'target' => $this->target,
            'source_handle' => $this->sourceHandle,
            'marker_end' => $this->markerEnd,
            'style' => $this->style,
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
