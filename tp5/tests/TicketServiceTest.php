<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;

$service = new TicketService(new InMemoryTicketRepository());
$user = new Client(1, 'Alice', 'alice@example.com');
$ticket = $service->createTicket('Panne ordinateur', 'Il ne démarre plus.', $user);

echo 'Création : ' . $ticket->getTitle() . PHP_EOL;

try {
    $service->createTicket('', 'Description', $user);
} catch (\InvalidArgumentException $error) {
    echo "Titre vide refusé : OK\n";
}

$service->closeTicket($ticket->getId());
echo $ticket->getStatus() === 'ferme' ? "Fermeture : OK\n" : "Fermeture : ÉCHEC\n";

try {
    $service->closeTicket($ticket->getId());
} catch (\RuntimeException $error) {
    echo "Deuxième fermeture refusée : OK\n";
}
