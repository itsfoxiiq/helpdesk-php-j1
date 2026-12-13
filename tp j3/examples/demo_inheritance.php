<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');

echo $client->getDisplayName() . PHP_EOL;
echo $client->getRole() . PHP_EOL;
echo $technician->getDisplayName() . PHP_EOL;
echo $technician->getRole() . PHP_EOL;
echo $technician->getSpeciality() . PHP_EOL;
