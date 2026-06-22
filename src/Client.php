<?php

declare(strict_types=1);

namespace SaasCb\SprClient;

use SaasCb\SprClient\Exception\AuthenticationException;
use SaasCb\SprClient\Exception\NotFoundException;
use SaasCb\SprClient\Exception\ServerException;
use SaasCb\SprClient\Exception\SprException;
use SaasCb\SprClient\Exception\ValidationException;
use SaasCb\SprClient\Model\PaginatedResponse;
use SaasCb\SprClient\Model\PingResponse;
use SaasCb\SprClient\Model\TreeListData;
use SaasCb\SprClient\Model\TreeListResponse;
use SaasCb\SprClient\Model\RunReference;
use SaasCb\SprClient\Model\RunResult;
use SaasCb\SprClient\Model\RunStatus;
use SaasCb\SprClient\Model\Scoring;
use SaasCb\SprClient\Model\ScoringInput;
use SaasCb\SprClient\Model\Tree;
use SaasCb\SprClient\Request\CreateTreeRequest;
use SaasCb\SprClient\Request\EvaluateRequest;
use SaasCb\SprClient\Request\UpdateTreeRequest;
use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;

use function json_decode;

final readonly class Client
{
    private HttpClientInterface $httpClient;

    /**
     * @param array<string, mixed> $queryParameters
     */
    public function __construct(
        private Configuration $configuration,
        ?HttpClientInterface $httpClient = null,
        private array $queryParameters = [],
    ) {
        $this->httpClient = $httpClient ?? HttpClient::create();
    }

    /**
     * @param array<string, mixed> $queryParameters
     */
    public function withQueryParameters(array $queryParameters): self
    {
        return new self(
            configuration: $this->configuration,
            httpClient: $this->httpClient,
            queryParameters: array_merge($this->queryParameters, $queryParameters),
        );
    }

    public function ping(): PingResponse
    {
        $data = $this->request('GET', '/ping', false, [], false);

        return PingResponse::fromArray($data);
    }

    public function listTrees(): TreeListResponse
    {
        $options = [];
        if ($this->queryParameters !== []) {
            $options['query'] = $this->queryParameters;
        }

        $data = $this->request('GET', '/v1/spr/trees', true, $options);

        if (isset($data['data']) && is_array($data['data'])) {
            $code = (int) ($data['code'] ?? 200);
            $message = (string) ($data['message'] ?? 'OK');
            $payload = $data['data'];
        } else {
            $code = 200;
            $message = 'Список деревьев скоринга';
            $payload = $data;
        }

        $treesData = $payload['trees'] ?? $payload['items'] ?? [];
        $trees = [];
        foreach ($treesData as $tree) {
            if (is_array($tree)) {
                $trees[] = Tree::fromArray($tree);
            }
        }

        $total = (int) ($payload['total'] ?? count($trees));
        $page = (int) ($this->queryParameters['page'] ?? 1);
        $limit = (int) ($this->queryParameters['limit'] ?? 20);
        $sort = isset($this->queryParameters['sort']) ? (string) $this->queryParameters['sort'] : 'name';
        $order = isset($this->queryParameters['order']) ? (string) $this->queryParameters['order'] : 'asc';

        return new TreeListResponse(
            code: $code,
            message: $message,
            data: new TreeListData(
                items: $trees,
                count: count($trees),
                total: $total,
                page: $page,
                sort: $sort,
                order: $order,
                limit: $limit,
            ),
        );
    }

    public function getTree(string $uuid): Tree
    {
        $data = $this->request('GET', '/v1/spr/trees/' . $uuid);

        return Tree::fromArray($data);
    }

    public function createTree(CreateTreeRequest $request): Tree
    {
        $data = $this->request('POST', '/v1/spr/trees', true, [
            'json' => $request->toArray(),
        ]);

        return Tree::fromArray($data);
    }

    public function updateTree(string $uuid, UpdateTreeRequest $request): Tree
    {
        $data = $this->request('PUT', '/v1/spr/trees/' . $uuid, true, [
            'json' => $request->toArray(),
        ]);

        return Tree::fromArray($data);
    }

    public function deleteTree(string $uuid): void
    {
        $this->request('DELETE', '/v1/spr/trees/' . $uuid);
    }

    public function evaluateTree(string $uuid, EvaluateRequest $request): RunReference
    {
        $data = $this->request('POST', '/v1/spr/trees/' . $uuid . '/evaluate', true, [
            'json' => $request->toArray(),
        ]);

        return RunReference::fromArray($data);
    }

    /**
     * @return array<string, ScoringInput>
     */
    public function getTreeInputs(string $uuid): array
    {
        $data = $this->request('GET', '/v1/spr/trees/' . $uuid . '/inputs');

        $inputs = [];
        foreach ($data['scorings'] ?? [] as $name => $scoringInput) {
            if (is_array($scoringInput)) {
                $inputs[(string) $name] = ScoringInput::fromArray($scoringInput);
            }
        }

        return $inputs;
    }

    public function listScorings(?string $category = null): PaginatedResponse
    {
        $options = [];
        if ($category !== null) {
            $options['query'] = ['category' => $category];
        }

        $data = $this->request('GET', '/v1/spr/scorings', true, $options);

        $items = [];
        foreach ($data['scorings'] ?? [] as $scoring) {
            $items[] = Scoring::fromArray($scoring);
        }

        return new PaginatedResponse($items, $data['total'] ?? 0);
    }

    public function getRunStatus(string $runUuid): RunStatus
    {
        $data = $this->request('GET', '/v1/spr/runs/' . $runUuid . '/status');

        return RunStatus::fromArray($data);
    }

    public function getRunResult(string $runUuid): RunResult
    {
        $data = $this->request('GET', '/v1/spr/runs/' . $runUuid . '/result');

        return RunResult::fromArray($data);
    }

    /**
     * @return array<string, mixed>
     */
    private function request(
        string $method,
        string $path,
        bool $requireApiKey = true,
        array $options = [],
        bool $throwOnError = true,
    ): array {
        if ($requireApiKey && !$this->configuration->hasApiKey()) {
            throw new AuthenticationException(
                'API key is required for this operation',
                401,
            );
        }

        $url = $this->configuration->getBaseUrl() . $path;
        $options['timeout'] = $this->configuration->getTimeout();

        if ($requireApiKey) {
            $options['headers']['X-API-Key'] = $this->configuration->getApiKey();
        }

        try {
            $response = $this->httpClient->request($method, $url, $options);
            $statusCode = $response->getStatusCode();
            $content = $response->getContent(false);
        } catch (TransportExceptionInterface $e) {
            throw new ServerException(
                message: 'Transport error: ' . $e->getMessage(),
                httpStatusCode: 0,
                previous: $e,
            );
        }

        if ($throwOnError && $statusCode >= 400) {
            throw $this->createException($statusCode, $content);
        }

        return json_decode($content, true) ?? [];
    }

    private function createException(int $statusCode, string $content): SprException
    {
        $decoded = json_decode($content, true);
        $message = is_array($decoded) && isset($decoded['error'])
            ? (string) $decoded['error']
            : 'HTTP error ' . $statusCode;

        return match (true) {
            $statusCode === 401 || $statusCode === 403 => new AuthenticationException(
                message: $message,
                httpStatusCode: $statusCode,
                responseBody: $content,
            ),
            $statusCode === 404 => new NotFoundException(
                message: $message,
                httpStatusCode: $statusCode,
                responseBody: $content,
            ),
            $statusCode === 400 || $statusCode === 422 => new ValidationException(
                message: $message,
                httpStatusCode: $statusCode,
                responseBody: $content,
            ),
            $statusCode >= 500 => new ServerException(
                message: $message,
                httpStatusCode: $statusCode,
                responseBody: $content,
            ),
            default => new SprException(
                message: $message,
                httpStatusCode: $statusCode,
                responseBody: $content,
            ),
        };
    }
}
