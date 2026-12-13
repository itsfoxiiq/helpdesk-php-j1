<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Comment;
use App\Entities\Ticket;

$client = new Client(1, 'Alice', 'alice@example.com');
$technician = new Technician(2, 'Karim', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Mon ordinateur ne se connecte plus.', 'haute', 'ouvert', $client);

$ticket->assignTo($technician);
$ticket->addComment(new Comment(1, 12, 'Le problème continue.', $client));
$ticket->addComment(new Comment(2, 12, 'Je vais vérifier.', $technician));

$ticket->display();
echo "Commentaires :" . PHP_EOL;
foreach ($ticket->getComments() as $comment) {
    $comment->display();
}
