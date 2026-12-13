<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Repositories\InMemoryTicketRepository;
use App\Services\TicketService;
use App\Controllers\TicketController;

$repository = new InMemoryTicketRepository();
$service = new TicketService($repository);
$controller = new TicketController($service);

$user = new Client(1, 'Alice', 'alice@example.com');

$ticket1 = $controller->store('Écran noir au démarrage', 'Mon ordinateur affiche un écran noir.', $user);
$ticket2 = $controller->store('Problème de messagerie', 'Je ne peux plus envoyer de mails.', $user);

echo "LISTE DES TICKETS" . PHP_EOL;
foreach ($controller->index() as $ticket) {
    echo $ticket->getId() . ' - ' . $ticket->getTitle() . ' - ' . $ticket->getStatus() . PHP_EOL;
}

echo PHP_EOL . "DÉTAIL DU PREMIER TICKET" . PHP_EOL;
$controller->show($ticket1->getId())->display();

$controller->close($ticket1->getId());

echo PHP_EOL . "NOUVELLE LISTE" . PHP_EOL;
foreach ($controller->index() as $ticket) {
    echo $ticket->getId() . ' - ' . $ticket->getTitle() . ' - ' . $ticket->getStatus() . PHP_EOL;
}

echo PHP_EOL . "DEUXIÈME FERMETURE" . PHP_EOL;
try {
    $controller->close($ticket1->getId());
} catch (\RuntimeException $error) {
    echo 'Erreur : ' . $error->getMessage() . PHP_EOL;
}
