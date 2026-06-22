<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SaasCb\SprClient\Client;
use SaasCb\SprClient\Configuration;
use SaasCb\SprClient\Request\EvaluateRequest;

$config = new Configuration('https://gateway.example.com', 'your-api-key');
$client = new Client($config);

$treeUuid = '00000000-0000-0000-0000-000000000000';

$request = new EvaluateRequest(customerId: 123, applicationId: 'app-456')
    ->addContextField('birth_date', '1990-01-01')
    ->addContextField('passport', '1234567890');

$reference = $client->evaluateTree($treeUuid, $request);
echo "Run started: {$reference->getRunUuid()}, status: {$reference->getStatus()}\n";

// Простой polling результата
$maxAttempts = 30;
for ($i = 0; $i < $maxAttempts; $i++) {
    sleep(1);

    $status = $client->getRunStatus($reference->getRunUuid());
    echo "Attempt {$i}: {$status->getStatus()}\n";

    if ($status->getStatus() === 'completed') {
        $result = $client->getRunResult($reference->getRunUuid());
        echo "Final status: {$result->getFinalStatus()}\n";
        echo "Passed: " . ($result->isPassed() ? 'yes' : 'no') . "\n";
        echo "Score: {$result->getScore()}\n";
        break;
    }
}
