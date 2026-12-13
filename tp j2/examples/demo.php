$user = new \\Technician(

<?php

require_once __DIR__ . '/../src/Entity/user.php';
require_once __DIR__ . '/../src/Entity/technicien.php';
require_once __DIR__ . '/../src/Entity/comment.php';
require_once __DIR__ . '/../src/Entity/ticket.php';
require_once __DIR__ . '/../src/Entity/client.php';
require_once __DIR__ . '/../src/Entity/contract/notifiableInterface.php';

// Création d'un utilisateur
$user = new \Technician(
    1,
    "Alice Martin",
    "alice@example.com",
    "Support"
);

// Création d'un technicien
$technician = new \Technician(
    2,
    "Karim Dupont",
    "karim@example.com",
    "Réseau"
);

// Création d'un ticket
$ticket = new \Ticket(
    12,
    "Connexion impossible",
    "Problème de connexion réseau",
    "haute",
    "ouvert",
    $user
);

// Affectation du technicien
$ticket->assignTo($technician);

// Création des commentaires
$comment1 = new \Comment(
    1,
    12,
    "Le problème est toujours présent.",
    $user
);

$comment2 = new \Comment(
    2,
    12,
    "Je vais vérifier le réseau.",
    $technician
);

// Ajout des commentaires
$ticket->addComment($comment1);
$ticket->addComment($comment2);

// Affichage du ticket
$ticket->display();


// Fonction qui affiche une notification
function displayNotification(\NotifiableInterface $item): void
{
    echo $item->getNotificationMessage() . PHP_EOL;
}

// Création d'un client
$client = new \Client(
    1,
    "Alice Martin",
    "alice@example.com"
);

// Création d'un ticket
$ticket = new \Ticket(
    12,
    "Connexion impossible",
    "Problème réseau",
    "haute",
    "ouvert",
    $client
);

// Création d'un commentaire
$comment = new \Comment(
    1,
    12,
    "Le problème est toujours présent.",
    $client
);

// Afficher les notifications
displayNotification($ticket);
displayNotification($comment);

// Créer un tableau
$items = [
    $ticket,
    $comment
];

// Parcourir le tableau
foreach ($items as $item) {
    displayNotification($item);
}
