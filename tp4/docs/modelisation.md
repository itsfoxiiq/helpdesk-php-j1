# Modélisation Helpdesk

## Ticket
Propriétés : id, title, description, priority, status, creator,
assignedTechnician, comments.
Méthodes : display(), changeTitle(), changePriority(), close(),
assignTo(), unassign(), addComment(), getComments().

## User
Classe abstraite contenant id, name et email.

## Client et Technician
Héritent de User. Technician possède aussi une spécialité.

## Comment
Possède un identifiant, un identifiant de ticket, un contenu et un auteur.

## Notifications
Ticket et Comment implémentent NotifiableInterface.
