<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Exception;

use RuntimeException;
use Throwable;

class SprException extends RuntimeException
{
    public function __construct(
        string $message,
        private readonly int $httpStatusCode,
        private readonly ?string $responseBody = null,
        ?Throwable $previous = null,
    ) {
        parent::__construct($message, $httpStatusCode, $previous);
    }

    public function getHttpStatusCode(): int
    {
        return $this->httpStatusCode;
    }

    public function getResponseBody(): ?string
    {
        return $this->responseBody;
    }
}
