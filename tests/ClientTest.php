<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Tests;

use PHPUnit\Framework\TestCase;
use SaasCb\SprClient\Client;
use SaasCb\SprClient\Configuration;
use SaasCb\SprClient\Exception\AuthenticationException;
use SaasCb\SprClient\Exception\NotFoundException;
use SaasCb\SprClient\Exception\ServerException;
use SaasCb\SprClient\Model\TreeListResponse;
use SaasCb\SprClient\Request\EvaluateRequest;
use Symfony\Component\HttpClient\MockHttpClient;
use Symfony\Component\HttpClient\Response\MockResponse;

final class ClientTest extends TestCase
{
    private const BASE_URL = 'https://api.example.com';
    private const API_KEY = 'test-api-key';

    public function testPingSuccessWithoutApiKey(): void
    {
        $httpClient = new MockHttpClient(
            function (string $method, string $url, array $options): MockResponse {
                self::assertSame('GET', $method);
                self::assertSame(self::BASE_URL . '/ping', $url);
                self::assertArrayNotHasKey('X-API-Key', $options['headers'] ?? []);

                return new MockResponse(json_encode(['status' => 'ok', 'spr' => true]));
            },
        );

        $client = new Client(new Configuration(self::BASE_URL), $httpClient);
        $ping = $client->ping();

        self::assertSame('ok', $ping->getStatus());
        self::assertTrue($ping->isSpr());
    }

    public function testPingFailure(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(
                json_encode(['status' => 'error', 'spr' => false, 'error' => 'connection refused']),
                ['http_code' => 503],
            ),
        ]);

        $client = new Client(new Configuration(self::BASE_URL), $httpClient);
        $ping = $client->ping();

        self::assertSame('error', $ping->getStatus());
        self::assertFalse($ping->isSpr());
        self::assertSame('connection refused', $ping->getError());
    }

    public function testListTreesSendsApiKey(): void
    {
        $httpClient = new MockHttpClient(
            function (string $method, string $url, array $options): MockResponse {
                self::assertSame('GET', $method);
                self::assertSame(self::BASE_URL . '/v1/spr/trees', $url);
                self::assertStringContainsString(self::API_KEY, json_encode($options));

                return new MockResponse(json_encode([
                    'trees' => [
                        [
                            'uuid' => 'tree-1',
                            'name' => 'Tree One',
                            'config' => ['nodes' => [], 'edges' => []],
                            'is_active' => true,
                            'is_default' => false,
                        ],
                    ],
                    'total' => 1,
                ]));
            },
        );

        $client = new Client($this->config(), $httpClient);
        $response = $client->listTrees();

        self::assertInstanceOf(TreeListResponse::class, $response);
        self::assertSame(200, $response->getCode());
        self::assertCount(1, $response->getData()->getItems());
        self::assertSame('tree-1', $response->getData()->getItems()[0]->getUuid());
    }

    public function testListTreesWithQueryParameters(): void
    {
        $httpClient = new MockHttpClient(
            function (string $method, string $url, array $options): MockResponse {
                self::assertSame('GET', $method);
                self::assertStringStartsWith(self::BASE_URL . '/v1/spr/trees', $url);
                self::assertStringContainsString('name=foo', $url);
                self::assertStringContainsString('page=2', $url);
                self::assertStringContainsString('limit=10', $url);
                self::assertStringContainsString('sort=created_at', $url);
                self::assertStringContainsString('order=desc', $url);

                return new MockResponse(json_encode([
                    'trees' => [
                        [
                            'uuid' => 'tree-2',
                            'name' => 'Tree Two',
                            'config' => ['nodes' => [], 'edges' => []],
                            'is_active' => true,
                            'is_default' => false,
                        ],
                    ],
                    'total' => 5,
                ]));
            },
        );

        $client = new Client($this->config(), $httpClient);
        $response = $client->withQueryParameters([
            'name' => 'foo',
            'page' => 2,
            'limit' => 10,
            'sort' => 'created_at',
            'order' => 'desc',
        ])->listTrees();

        $data = $response->getData();
        self::assertSame(200, $response->getCode());
        self::assertSame(2, $data->getPage());
        self::assertSame(10, $data->getLimit());
        self::assertSame('created_at', $data->getSort());
        self::assertSame('desc', $data->getOrder());
        self::assertSame(1, $data->getCount());
        self::assertSame(5, $data->getTotal());
    }

    public function testListTreesWrappedResponse(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(json_encode([
                'code' => 200,
                'message' => 'Список деревьев',
                'data' => [
                    'items' => [
                        [
                            'uuid' => 'tree-3',
                            'name' => 'Tree Three',
                            'config' => ['nodes' => [], 'edges' => []],
                            'is_active' => true,
                            'is_default' => false,
                        ],
                    ],
                    'total' => 1,
                ],
            ])),
        ]);

        $client = new Client($this->config(), $httpClient);
        $response = $client->listTrees();

        self::assertSame(200, $response->getCode());
        self::assertSame('Список деревьев', $response->getMessage());
        self::assertCount(1, $response->getData()->getItems());
        self::assertSame('tree-3', $response->getData()->getItems()[0]->getUuid());
    }

    public function testEvaluateTree(): void
    {
        $httpClient = new MockHttpClient(
            function (string $method, string $url, array $options): MockResponse {
                self::assertSame('POST', $method);
                self::assertSame(self::BASE_URL . '/v1/spr/trees/tree-1/evaluate', $url);

                $body = json_decode($options['body'] ?? '[]', true);
                self::assertSame(123, $body['customer_id']);
                self::assertSame('app-456', $body['application_id']);
                self::assertSame('1990-01-01', $body['context']['birth_date']);

                return new MockResponse(json_encode(['run_uuid' => 'run-1', 'status' => 'in_progress']));
            },
        );

        $client = new Client($this->config(), $httpClient);
        $request = (new EvaluateRequest(customerId: 123, applicationId: 'app-456'))
            ->addContextField('birth_date', '1990-01-01');

        $result = $client->evaluateTree('tree-1', $request);

        self::assertSame('run-1', $result->getRunUuid());
        self::assertSame('in_progress', $result->getStatus());
    }

    public function testGetRunStatus(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(json_encode([
                'run_uuid' => 'run-1',
                'status' => 'running',
                'total_nodes' => 3,
                'completed_nodes' => 1,
                'running_nodes' => 1,
                'nodes' => [],
            ])),
        ]);

        $client = new Client($this->config(), $httpClient);
        $status = $client->getRunStatus('run-1');

        self::assertSame('run-1', $status->getRunUuid());
        self::assertSame('running', $status->getStatus());
    }

    public function testGetRunResult(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(json_encode([
                'run_uuid' => 'run-1',
                'status' => 'completed',
                'passed' => true,
                'score' => 85,
                'final_status' => 'APPROVED',
                'nodes' => [],
            ])),
        ]);

        $client = new Client($this->config(), $httpClient);
        $result = $client->getRunResult('run-1');

        self::assertTrue($result->isPassed());
        self::assertSame(85, $result->getScore());
    }

    public function testListScorings(): void
    {
        $httpClient = new MockHttpClient(
            function (string $method, string $url, array $options): MockResponse {
                self::assertSame('GET', $method);
                self::assertStringStartsWith(self::BASE_URL . '/v1/spr/scorings', $url);
                self::assertStringContainsString('category=basic', $url);

                return new MockResponse(json_encode([
                    'scorings' => [
                        [
                            'code' => 'passport_check',
                            'name' => 'Passport',
                            'category' => 'basic',
                            'input_fields' => ['passport'],
                            'output_types' => ['pass'],
                        ],
                    ],
                    'total' => 1,
                ]));
            },
        );

        $client = new Client($this->config(), $httpClient);
        $response = $client->listScorings('basic');

        self::assertSame(1, $response->getTotal());
        self::assertSame('passport_check', $response->getItems()[0]->getCode());
    }

    public function testGetTreeInputs(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(json_encode([
                'tree_uuid' => 'tree-1',
                'scorings' => [
                    'passport_check' => [
                        'code' => 'passport_check',
                        'input_fields' => [
                            ['name' => 'passport', 'required' => true, 'description' => null, 'format' => null],
                        ],
                    ],
                ],
            ])),
        ]);

        $client = new Client($this->config(), $httpClient);
        $inputs = $client->getTreeInputs('tree-1');

        self::assertArrayHasKey('passport_check', $inputs);
        self::assertSame('passport_check', $inputs['passport_check']->getCode());
    }

    public function testDeleteTree(): void
    {
        $httpClient = new MockHttpClient(
            function (string $method, string $url): MockResponse {
                self::assertSame('DELETE', $method);
                self::assertSame(self::BASE_URL . '/v1/spr/trees/tree-1', $url);

                return new MockResponse('', ['http_code' => 204]);
            },
        );

        $client = new Client($this->config(), $httpClient);
        $client->deleteTree('tree-1');

        self::assertTrue(true);
    }

    public function testMissingApiKeyThrowsForProtectedEndpoint(): void
    {
        $client = new Client(new Configuration(self::BASE_URL));

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('API key is required');

        $client->listTrees();
    }

    public function testAuthenticationExceptionOn401(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(
                json_encode(['error' => 'invalid api key']),
                ['http_code' => 401],
            ),
        ]);

        $client = new Client($this->config(), $httpClient);

        $this->expectException(AuthenticationException::class);
        $this->expectExceptionMessage('invalid api key');

        $client->listTrees();
    }

    public function testNotFoundExceptionOn404(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(
                json_encode(['error' => 'tree not found']),
                ['http_code' => 404],
            ),
        ]);

        $client = new Client($this->config(), $httpClient);

        $this->expectException(NotFoundException::class);
        $this->expectExceptionMessage('tree not found');

        $client->getTree('missing');
    }

    public function testServerExceptionOn500(): void
    {
        $httpClient = new MockHttpClient([
            new MockResponse(
                json_encode(['error' => 'internal error']),
                ['http_code' => 500],
            ),
        ]);

        $client = new Client($this->config(), $httpClient);

        $this->expectException(ServerException::class);
        $this->expectExceptionMessage('internal error');

        $client->listTrees();
    }

    private function config(): Configuration
    {
        return new Configuration(self::BASE_URL, self::API_KEY);
    }
}
