<?php

declare(strict_types=1);

namespace SaasCb\SprClient\Tests;

use PHPUnit\Framework\TestCase;
use SaasCb\SprClient\Model\PaginatedResponse;
use SaasCb\SprClient\Model\PingResponse;
use SaasCb\SprClient\Model\RunReference;
use SaasCb\SprClient\Model\RunResult;
use SaasCb\SprClient\Model\RunStatus;
use SaasCb\SprClient\Model\Scoring;
use SaasCb\SprClient\Model\ScoringInput;
use SaasCb\SprClient\Model\Tree;
use SaasCb\SprClient\Model\TreeListData;
use SaasCb\SprClient\Model\TreeListResponse;

final class ModelTest extends TestCase
{
    public function testPingResponseFromArray(): void
    {
        $model = PingResponse::fromArray([
            'status' => 'ok',
            'spr' => true,
        ]);

        self::assertSame('ok', $model->getStatus());
        self::assertTrue($model->isSpr());
        self::assertNull($model->getError());
    }

    public function testPingResponseWithError(): void
    {
        $model = PingResponse::fromArray([
            'status' => 'error',
            'spr' => false,
            'error' => 'connection refused',
        ]);

        self::assertFalse($model->isSpr());
        self::assertSame('connection refused', $model->getError());
    }

    public function testTreeFromArray(): void
    {
        $model = Tree::fromArray([
            'uuid' => 'tree-uuid',
            'name' => 'Test Tree',
            'config' => [
                'nodes' => [
                    [
                        'id' => 'n1',
                        'type' => 'scoring',
                        'code' => 'passport_check',
                        'position' => ['x' => 10.5, 'y' => 20.0],
                    ],
                ],
                'edges' => [],
            ],
            'is_active' => true,
            'is_default' => false,
            'created_by' => 'admin',
            'created_at' => '2026-01-01T00:00:00Z',
        ]);

        self::assertSame('tree-uuid', $model->getUuid());
        self::assertSame('Test Tree', $model->getName());
        self::assertTrue($model->isActive());
        self::assertCount(1, $model->getConfig()->getNodes());
        self::assertSame('passport_check', $model->getConfig()->getNodes()[0]->getCode());
    }

    public function testScoringFromArray(): void
    {
        $model = Scoring::fromArray([
            'code' => 'passport_check',
            'name' => 'Проверка паспорта',
            'category' => 'basic',
            'input_fields' => ['passport'],
            'output_types' => ['pass', 'fail'],
            'config_schema' => ['type' => 'object'],
        ]);

        self::assertSame('passport_check', $model->getCode());
        self::assertSame(['passport'], $model->getInputFields());
        self::assertSame(['type' => 'object'], $model->getConfigSchema());
    }

    public function testRunReferenceFromArray(): void
    {
        $model = RunReference::fromArray([
            'run_uuid' => 'run-uuid',
            'status' => 'in_progress',
        ]);

        self::assertSame('run-uuid', $model->getRunUuid());
        self::assertSame('in_progress', $model->getStatus());
    }

    public function testRunStatusFromArray(): void
    {
        $model = RunStatus::fromArray([
            'run_uuid' => 'run-uuid',
            'status' => 'running',
            'total_nodes' => 5,
            'completed_nodes' => 2,
            'running_nodes' => 1,
            'nodes' => [
                [
                    'node_id' => 'n1',
                    'node_code' => 'passport_check',
                    'status' => 'running',
                    'execution_time_ms' => 100,
                ],
            ],
        ]);

        self::assertSame(5, $model->getTotalNodes());
        self::assertCount(1, $model->getNodes());
        self::assertSame(100, $model->getNodes()[0]->getExecutionTimeMs());
    }

    public function testRunResultFromArray(): void
    {
        $model = RunResult::fromArray([
            'run_uuid' => 'run-uuid',
            'status' => 'completed',
            'passed' => true,
            'score' => 85,
            'final_status' => 'APPROVED',
            'nodes' => [
                [
                    'node_id' => 'n1',
                    'node_code' => 'passport_check',
                    'passed' => true,
                    'score' => 85,
                    'execution_time_ms' => 120,
                ],
            ],
        ]);

        self::assertTrue($model->isPassed());
        self::assertSame(85, $model->getScore());
        self::assertSame('APPROVED', $model->getFinalStatus());
    }

    public function testScoringInputFromArray(): void
    {
        $model = ScoringInput::fromArray([
            'code' => 'passport_check',
            'input_fields' => [
                [
                    'name' => 'passport',
                    'required' => true,
                    'description' => 'Серия и номер паспорта',
                    'format' => 'string',
                ],
            ],
        ]);

        self::assertSame('passport_check', $model->getCode());
        self::assertCount(1, $model->getInputFields());
        self::assertTrue($model->getInputFields()[0]->isRequired());
    }

    public function testPaginatedResponseFromArray(): void
    {
        $response = PaginatedResponse::fromArray(
            [
                'items' => [
                    ['code' => 's1', 'name' => 'One', 'input_fields' => [], 'output_types' => []],
                    ['code' => 's2', 'name' => 'Two', 'input_fields' => [], 'output_types' => []],
                ],
                'total' => 2,
            ],
            static fn (array $data): Scoring => Scoring::fromArray($data),
        );

        self::assertCount(2, $response->getItems());
        self::assertSame(2, $response->getTotal());
        self::assertInstanceOf(Scoring::class, $response->getItems()[0]);
    }

    public function testTreeListResponseSerialization(): void
    {
        $tree = Tree::fromArray([
            'uuid' => 'tree-uuid',
            'name' => 'Test Tree',
            'config' => ['nodes' => [], 'edges' => []],
            'is_active' => true,
            'is_default' => false,
        ]);

        $data = new TreeListData(
            items: [$tree],
            count: 1,
            total: 10,
            page: 1,
            sort: 'name',
            order: 'asc',
            limit: 20,
        );
        $response = new TreeListResponse(200, 'Список деревьев', $data);

        self::assertSame(200, $response->getCode());
        self::assertSame('Список деревьев', $response->getMessage());
        self::assertSame(1, $response->getData()->getCount());
        self::assertSame(10, $response->getData()->getTotal());

        $serialized = $response->jsonSerialize();
        self::assertSame(200, $serialized['code']);
        self::assertSame('Список деревьев', $serialized['message']);
        self::assertSame('tree-uuid', $serialized['data']['data'][0]['uuid']);
        self::assertSame(10, $serialized['data']['total']);
    }
}
