# Bilan – Jour 1

## 1. Quelle est la différence entre une classe et un objet ?

Une classe est un modèle qui définit les propriétés et les méthodes d'un élément. Un objet est une instance créée à partir de cette classe.

## 2. Pourquoi peut-on créer plusieurs objets à partir d'une même classe ?

On peut créer plusieurs objets à partir d'une même classe parce que celle-ci sert de modèle. Chaque objet possède ses propres valeurs et fonctionne indépendamment des autres.

## 3. Quel est le rôle du constructeur ?

Le constructeur est une méthode spéciale appelée automatiquement lors de la création d'un objet. Il permet d'initialiser ses propriétés.

## 4. À quoi servent les propriétés ?

Les propriétés servent à stocker les informations et les caractéristiques d'un objet. Dans notre projet, elles permettent notamment de stocker l'identifiant, le titre, la description, la priorité et l'état d'un ticket.

## 5. Quelle est la différence entre une propriété et une méthode ?

Une propriété représente une donnée de l'objet, tandis qu'une méthode représente une action que l'objet peut effectuer.

## 6. Pourquoi utilise-t-on des propriétés privées ?

Les propriétés privées permettent de protéger les données d'un objet. Elles empêchent leur modification directe depuis l'extérieur de la classe.

## 7. Quel est le rôle d'une méthode publique ?

Une méthode publique permet d'effectuer des actions sur un objet depuis l'extérieur de sa classe. Elle permet notamment de consulter ou de modifier certaines informations.

## 8. Pourquoi faut-il contrôler les valeurs reçues par une méthode ?

Il faut contrôler les valeurs reçues pour éviter les erreurs et empêcher l'enregistrement de données incorrectes. Cela permet de conserver la cohérence des informations.

## 9. Quelle différence existe entre une méthode d'instance et une méthode statique ?

Une méthode d'instance appartient à un objet et peut accéder à ses propriétés grâce à `$this`. Une méthode statique appartient directement à la classe et peut être appelée sans créer d'objet.

## 10. Pourquoi est-il préférable de séparer la classe Ticket du fichier qui exécute le scénario ?

Cela permet de mieux organiser le code et de séparer les responsabilités. La classe Ticket contient les propriétés et les méthodes, tandis que le fichier index.php permet de créer et de manipuler les objets.