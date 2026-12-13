# Revue de sécurité – TP Jour 5

> Revue statique du code présent dans le dossier. Les tests navigateur et MySQL restent à effectuer localement.

| Contrôle | État | Commentaire |
|---|---|---|
| Requêtes PDO préparées pour les valeurs utilisateur | Conforme à la lecture du code | `TicketRepository` et `UserRepository` utilisent `prepare()` puis `execute()` avec paramètres. |
| Échappement HTML des données affichées | Conforme à la lecture du code | Les valeurs dynamiques de `public/index.php` et `public/login.php` passent par `e()`, basée sur `htmlspecialchars(…, ENT_QUOTES, 'UTF-8')`. |
| Validation serveur des champs obligatoires | Conforme à la lecture du code | `TicketService::createTicket()` contrôle le titre, la longueur de description, la priorité et l'identifiant utilisateur. |
| Liste autorisée des priorités | Conforme à la lecture du code | `low`, `normal`, `high`, `urgent`. |
| Liste autorisée des statuts | Partiel | `TicketService::updateTicket()` valide les statuts, mais l'interface ne propose pas encore le changement de statut. |
| Erreurs techniques masquées à l'utilisateur | À vérifier | La connexion PDO journalise le détail et renvoie un message générique ; vérifier les autres exceptions en situation réelle. |
| Secrets absents du dépôt | À vérifier avant push | `config/database.php` utilise des variables d'environnement et `.env` est ignoré. Contrôler `git status` et les fichiers déjà suivis. |
| Hachage des mots de passe | Conforme à la lecture du code | `AuthService` utilise `password_verify()` ; le script de création utilise `password_hash()`. |
| Pages protégées | Conforme à la lecture du code | `public/index.php` appelle `requireLogin()`. |
| Protection CSRF des formulaires POST | Conforme à la lecture du code | Les formulaires incluent un jeton et `verifyCsrf()` vérifie avec `hash_equals()`. |
| Suppression par POST | Conforme à la lecture du code | La suppression est déclenchée par un formulaire `method="post"`. |

## Tests manuels à réaliser

- Saisir une apostrophe dans le titre et la description ; vérifier que la création fonctionne normalement.
- Saisir du texte ressemblant à une balise HTML ; vérifier qu'il s'affiche comme du texte et n'est pas interprété.
- Envoyer une priorité non autorisée ; vérifier le refus côté serveur.
- Ouvrir une page protégée sans session ; vérifier la redirection.
- Soumettre un formulaire sans jeton CSRF ou avec un jeton invalide ; vérifier le refus.
- Vérifier qu'aucun mot de passe réel ni fichier `.env` n'est suivi par Git.

## Limites connues

- Les contrôles ci-dessus sont une revue du code, pas un audit de sécurité complet.
- Les tests manuels restent à exécuter sur WampServer.
- Le détail d'un ticket et le changement de statut ne sont pas encore disponibles dans l'interface.
