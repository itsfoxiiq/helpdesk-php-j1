<?php

use App\Entities\Client;
use App\Entities\Technician;
use App\Entities\Comment;
use App\Entities\Ticket;

$client = new Client(1, 'Alice Martin', 'alice@example.com');
$technician = new Technician(2, 'Karim Dupont', 'karim@example.com', 'Réseau');
$ticket = new Ticket(12, 'Connexion impossible', 'Probleme de connexionn reseau', 'haute', 'ouvert', $client);

$ticket->assignTo($technician);
$ticket->addComment(new Comment(1, 12, 'Le problème est toujours présent.', $client));
$ticket->addComment(new Comment(2, 12, 'Je vais vérifier le réseau.', $technician));

$ticket->display();
echo "Commentaires :" . PHP_EOL;
foreach ($ticket->getComments() as $comment) {
    $comment->display();
}
