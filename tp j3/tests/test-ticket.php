<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;

$user = new Client(1, 'Alice', 'alice@example.com');
$ticket = new Ticket(1, 'Ordinateur en panne', 'Il ne démarre plus.', 'haute', 'ouvert', $user);
$ticket->display();
$ticket->changeTitle('Ordinateur hors service');
$ticket->changePriority('critique');
$ticket->close();

echo PHP_EOL . 'Après modification :' . PHP_EOL;
$ticket->display();
