<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SaasCb\SprClient\Client;
use SaasCb\SprClient\Configuration;

$config = new Configuration('https://gateway.example.com', 'your-api-key');
$client = new Client($config);

$filters = [
    'name' => '', // подстановочный поиск по имени (ILIKE)
    'page' => 1,
    'limit' => 20,
    'sort' => 'name',
    'order' => 'asc',
];

$response = $client->withQueryParameters(array_filter($filters))->listTrees();
$data = $response->getData();

echo "Code: {$response->getCode()}\n";
echo "Message: {$response->getMessage()}\n";
echo "Page: {$data->getPage()}, Limit: {$data->getLimit()}, Sort: {$data->getSort()}, Order: {$data->getOrder()}\n";
echo "Count: {$data->getCount()}, Total: {$data->getTotal()}\n";

foreach ($data->getItems() as $tree) {
    echo sprintf(
        "[%s] %s (active=%s, default=%s)\n",
        $tree->getUuid(),
        $tree->getName(),
        $tree->isActive() ? 'yes' : 'no',
        $tree->isDefault() ? 'yes' : 'no',
    );
}
