<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use SaasCb\SprClient\Client;
use SaasCb\SprClient\Configuration;

$config = new Configuration('https://gateway.example.com');
$client = new Client($config);

$ping = $client->ping();

if ($ping->isSpr()) {
    echo "Gateway доступен, SPR reachable.\n";
} else {
    echo "Gateway доступен, но SPR недоступен: {$ping->getError()}\n";
}
