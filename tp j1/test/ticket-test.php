
<?php

require_once '../src/ticket.php';

$ticket1 = new ticket(
    1,
    "Ordinateur ne démarre plus",
    "L'ordinateur ne s'allume plus",
    "haute",
    "ouvert"
);

$ticket2 = new ticket(
    2,
    "Impossible d'accéder à la messagerie",
    "La connexion à la messagerie échoue",
    "normale",
    "ouvert"
);
