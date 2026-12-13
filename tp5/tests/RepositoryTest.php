<?php
require_once __DIR__ . '/../vendor/autoload.php';

use App\Entities\Client;
use App\Entities\Ticket;
use App\Repositories\InMemoryTicketRepository;

$repo = new InMemoryTicketRepository();
$user = new Client(1, 'Alice', 'alice@example.com');
$t1 = new Ticket(1, 'Panne PC', 'Écran noir', 'haute', 'ouvert', $user);
$t2 = new Ticket(2, 'Réseau', 'Pas de connexion', 'normale', 'ouvert', $user);

$repo->save($t1);
$repo->save($t2);

echo count($repo->findAll()) === 2 ? "Liste : OK\n" : "Liste : ÉCHEC\n";
echo $repo->findById(2) === $t2 ? "Recherche : OK\n" : "Recherche : ÉCHEC\n";
echo $repo->findById(99) === null ? "Inexistant : OK\n" : "Inexistant : ÉCHEC\n";
echo $repo->delete(2) ? "Suppression : OK\n" : "Suppression : ÉCHEC\n";
echo !$repo->delete(99) ? "Suppression impossible : OK\n" : "Suppression impossible : ÉCHEC\n";
