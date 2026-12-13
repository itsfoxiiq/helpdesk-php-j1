# Fiche de recette fonctionnelle – TP Jour 5

> **Important :** les scénarios ci-dessous sont préparés à partir du code du projet. Ils n'ont pas été exécutés sur le WampServer de l'apprenant. Il faut remplacer `À TESTER` par `PASS`, `FAIL`, `BLOCKED` ou `N/A` après vérification réelle et ajouter les captures demandées.

## Environnement

- Application : Helpdesk – PHP 8 / PDO / MySQL
- Serveur prévu : WampServer (Apache + MySQL)
- Base : `helpdesk`
- Date de recette : à compléter
- Version / commit : à compléter

## Scénarios

| ID | Scénario | Résultat attendu | Statut | Preuve / résultat observé |
|---|---|---|---|---|
| REC-01 | Ouvrir `http://localhost/helpdesk_tp1_tp3/public/login.php` | Le formulaire de connexion s'affiche | À TESTER | À compléter |
| REC-02 | Se connecter avec un compte fictif existant | La session est créée et la liste s'affiche | À TESTER | À compléter |
| REC-03 | Créer un ticket avec un titre, une description d'au moins 10 caractères et une priorité autorisée | Le ticket est enregistré et apparaît dans la liste | À TESTER | Noter l'ID |
| REC-04 | Envoyer un titre vide ou une description trop courte | La validation serveur refuse la création | À TESTER | À compléter |
| REC-05 | Ouvrir le détail d'un ticket identifié | Fonctionnalité non présente dans l'interface actuelle | N/A | Détail individuel non implémenté |
| REC-06 | Rechercher un identifiant de ticket inexistant via une page de détail | Fonctionnalité non présente dans l'interface actuelle | N/A | Pas de page de détail |
| REC-07 | Changer le statut d'un ticket | Fonctionnalité non présente dans l'interface actuelle | N/A | Modification du statut non exposée dans l'interface |
| REC-08 | Ouvrir `index.php` sans être connecté | Redirection vers `login.php` | À TESTER | À compléter |
| REC-09 | Supprimer un ticket depuis le formulaire | Le ticket est supprimé après envoi POST avec jeton CSRF valide | À TESTER | À compléter |
| REC-10 | Envoyer une priorité inconnue directement dans le POST | Le Service refuse la valeur | À TESTER | À compléter |

## Anomalies / limites connues

1. La page de détail d'un ticket n'est pas encore développée.
2. Le changement de statut n'est pas encore disponible depuis l'interface.
3. La recette doit être exécutée sur l'installation locale avec MySQL actif ; aucun résultat PASS ne doit être déclaré avant ce test.
4. L'interface est actuellement une interface minimale ; vérifier son rendu dans le navigateur et sur écran étroit.

## Résultat de la recette

À compléter après les tests réels. Ne pas présenter les scénarios `N/A` comme des fonctionnalités livrées.
