<?php
echo "Bienvenue sur le projet helpdesk !";
?>

<?php

require_once 'src/ticket.php';

$ticket1 = new ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus.",
    "haute",
    "ouvert"
);

$ticket2 = new ticket(
    2,
    "Problème de connexion Wi-Fi",
    "Impossible de se connecter au réseau Wi-Fi.",
    "normale",
    "ouvert"
);

$ticket3 = new ticket(
    3,
    "Accès à la messagerie impossible",
    "L'utilisateur ne peut plus accéder à sa messagerie.",
    "critique",
    "ouvert"
);

echo "TICKETS INITIAUX";

$ticket1->display();
$ticket2->display();
$ticket3->display();


$ticket1->changePriority("critique");


$ticket2->changeTitle("Connexion Wi-Fi hors service");


$ticket3->close();

// Affichage final
echo "ETAT FINAL DES TICKETS";

$ticket1->display();
$ticket2->display();
$ticket3->display();

