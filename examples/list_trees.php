<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SaasCb\SprClient\Client;
use SaasCb\SprClient\Configuration;

$config = new Configuration('https://gateway.example.com', 'your-api-key');
$client = new Client($config);

foreach ($client->listTrees() as $tree) {
    echo sprintf(
        "[%s] %s (active=%s, default=%s)\n",
        $tree->getUuid(),
        $tree->getName(),
        $tree->isActive() ? 'yes' : 'no',
        $tree->isDefault() ? 'yes' : 'no',
    );
}
