<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Contracts\NotifiableInterface;
use App\Entities\Client;
use App\Entities\Comment;
use App\Entities\Ticket;

function displayNotification(NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}

$user = new Client(1, 'Alice', 'alice@example.com');
$ticket = new Ticket(12, 'Connexion impossible', 'Problème réseau', 'haute', 'ouvert', $user);
$comment = new Comment(1, 12, 'Le problème persiste.', $user);

foreach ([$ticket, $comment] as $item) {
    displayNotification($item);
}
