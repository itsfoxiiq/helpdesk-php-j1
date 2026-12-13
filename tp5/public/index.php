<?php
require_once __DIR__ . '/_init.php';
requireLogin();

use App\Repositories\TicketRepository;
use App\Services\TicketService;

$user = $_SESSION['user'];
$service = new TicketService(new TicketRepository());
$message = '';
$messageType = 'info';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    try {
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $id = $service->createTicket(
                (string)($_POST['title'] ?? ''),
                (string)($_POST['description'] ?? ''),
                (string)($_POST['priority'] ?? 'normal'),
                (int)$user['id']
            );
            $message = "Le ticket #{$id} a bien été créé.";
            $messageType = 'success';
        } elseif ($action === 'delete') {
            $deleted = $service->deleteTicket((int)($_POST['id'] ?? 0), (int)$user['id'], (string)$user['role']);
            $message = $deleted ? 'Le ticket a bien été supprimé.' : 'Le ticket demandé est introuvable.';
            $messageType = $deleted ? 'success' : 'warning';
        } else {
            $message = 'Action non reconnue.';
            $messageType = 'warning';
        }
    } catch (Throwable $e) {
        $message = $e instanceof \InvalidArgumentException ? $e->getMessage() : 'Une erreur est survenue. Réessaie plus tard.';
        $messageType = 'danger';
        if (!$e instanceof \InvalidArgumentException) {
            error_log($e->getMessage());
        }
    }
}

$tickets = $service->getTicketsForUser((int)$user['id'], (string)$user['role']);
$priorityLabels = ['low' => 'Basse', 'normal' => 'Normale', 'high' => 'Haute', 'urgent' => 'Urgente'];
$statusLabels = ['open' => 'Ouvert', 'in_progress' => 'En cours', 'waiting' => 'En attente', 'closed' => 'Fermé'];
$priorityClasses = ['low' => 'secondary', 'normal' => 'primary', 'high' => 'warning', 'urgent' => 'danger'];
$statusClasses = ['open' => 'primary', 'in_progress' => 'info', 'waiting' => 'warning', 'closed' => 'success'];
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Helpdesk – Tickets</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">Helpdesk</a>
        <div class="ms-auto d-flex align-items-center gap-3 text-white">
            <span><?= e($user['firstname'] . ' ' . $user['lastname']) ?></span>
            <a class="btn btn-outline-light btn-sm" href="logout.php">Déconnexion</a>
        </div>
    </div>
</nav>
<main class="container py-4">
    <header class="mb-4">
        <h1 class="h2">Gestion des tickets</h1>
        <p class="text-secondary mb-0">Consulte et crée tes demandes informatiques.</p>
    </header>

    <?php if ($message !== ''): ?>
        <div class="alert alert-<?= e($messageType) ?>" role="alert"><?= e($message) ?></div>
    <?php endif; ?>

    <section class="card shadow-sm mb-4">
        <div class="card-header bg-white"><h2 class="h5 mb-0">Créer un ticket</h2></div>
        <div class="card-body">
            <form method="post" action="index.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <input type="hidden" name="action" value="create">
                <div class="mb-3">
                    <label class="form-label" for="title">Sujet</label>
                    <input class="form-control" id="title" name="title" maxlength="180" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="4" minlength="10" required></textarea>
                    <div class="form-text">10 caractères minimum.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="priority">Priorité</label>
                    <select class="form-select" id="priority" name="priority" required>
                        <option value="low">Basse</option><option value="normal" selected>Normale</option>
                        <option value="high">Haute</option><option value="urgent">Urgente</option>
                    </select>
                </div>
                <button class="btn btn-primary" type="submit">Créer le ticket</button>
            </form>
        </div>
    </section>

    <section>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Tickets</h2><span class="badge text-bg-secondary"><?= count($tickets) ?> ticket(s)</span>
        </div>
        <?php if ($tickets === []): ?>
            <div class="alert alert-info">Aucun ticket à afficher pour le moment.</div>
        <?php else: ?>
            <div class="row g-3">
                <?php foreach ($tickets as $ticket): ?>
                    <div class="col-12">
                        <article class="card shadow-sm">
                            <div class="card-body">
                                <div class="d-flex flex-wrap justify-content-between gap-2">
                                    <h3 class="h5">#<?= (int)$ticket['id'] ?> – <?= e($ticket['title']) ?></h3>
                                    <div class="d-flex gap-2">
                                        <span class="badge text-bg-<?= e($priorityClasses[$ticket['priority']] ?? 'secondary') ?>"><?= e($priorityLabels[$ticket['priority']] ?? $ticket['priority']) ?></span>
                                        <span class="badge text-bg-<?= e($statusClasses[$ticket['status']] ?? 'secondary') ?>"><?= e($statusLabels[$ticket['status']] ?? $ticket['status']) ?></span>
                                    </div>
                                </div>
                                <p class="mb-3 text-break"><?= nl2br(e($ticket['description'])) ?></p>
                                <form method="post" action="index.php" onsubmit="return confirm('Supprimer ce ticket ?');">
                                    <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>">
                                    <button class="btn btn-outline-danger btn-sm" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</main>
</body>
</html>
