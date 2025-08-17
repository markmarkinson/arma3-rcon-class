<?php
declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

use ArmaRcon\RconClient;

$host = $argv[1] ?? '127.0.0.1';
$port = (int)($argv[2] ?? 2302);
$pass = $argv[3] ?? 'changeme';

$client = new RconClient($host, $port, 2);
$client->connect($pass);

echo $client->command('players'), PHP_EOL;
$client->sayGlobal('Hello from arma-rcon-modern!');
$client->disconnect();
