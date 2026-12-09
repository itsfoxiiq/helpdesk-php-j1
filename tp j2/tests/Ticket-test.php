
<?php

require_once __DIR__ . '/../src/Entity/User.php';
require_once __DIR__ . '/../src/Entity/Client.php';
require_once __DIR__ . '/../src/Entity/Technician.php';
require_once __DIR__ . '/../src/Entity/Comment.php';
require_once __DIR__ . '/../src/Entity/Ticket.php';

function verifier(bool $condition, string $message): void
{
    if (!$condition) {
        throw new Exception("ÉCHEC : " . $message);
    }

    echo "OK : " . $message . PHP_EOL;
}

$user = new \Client(1, "Alice Martin", "alice@example.com");

$technician = new \Technician(
    2,
    "Karim Dupont",
    "karim@example.com",
    "Réseau"
);

$ticket = new \Ticket(
    12,
    "Connexion impossible",
    "Problème réseau",
    "haute",
    "ouvert",
    $user
);

// Vérifier le créateur
verifier(
    $ticket->getCreator() === $user,
    "Le créateur du ticket est correct"
);

// Vérifier l'absence de technicien
verifier(
    $ticket->getAssignedTechnician() === null,
    "Un ticket peut être sans technicien"
);

// Affecter un technicien
$ticket->assignTo($technician);

verifier(
    $ticket->getAssignedTechnician() === $technician,
    "Le technicien est correctement affecté"
);

// Retirer l'affectation
$ticket->unassign();

verifier(
    $ticket->getAssignedTechnician() === null,
    "L'affectation peut être retirée"
);

// Ajouter deux commentaires
$comment1 = new \Comment(1, 12, "Premier message", $user);
$comment2 = new \Comment(2, 12, "Deuxième message", $technician);

$ticket->addComment($comment1);
$ticket->addComment($comment2);

verifier(
    count($ticket->getComments()) === 2,
    "Le ticket possède deux commentaires"
);

verifier(
    $ticket->getComments()[0] === $comment1,
    "Le premier commentaire est correct"
);

verifier(
    $ticket->getComments()[1] === $comment2,
    "Le deuxième commentaire est correct"
);
