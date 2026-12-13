<?php
require_once __DIR__ . '/_init.php';
requireLogin();
use App\Repositories\TicketRepository;
use App\Services\TicketService;
$user = $_SESSION['user'];
$service = new TicketService(new TicketRepository());
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    try {
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $id = $service->createTicket($_POST['title'] ?? '', $_POST['description'] ?? '', $_POST['priority'] ?? 'normal', (int)$user['id']);
            $message = "Ticket #$id créé.";
        } elseif ($action === 'delete') {
            $service->deleteTicket((int)($_POST['id'] ?? 0), (int)$user['id'], $user['role']);
            $message = 'Suppression effectuée.';
        }
    } catch (Throwable $e) { $message = $e->getMessage(); }
}
$tickets = $service->getTicketsForUser((int)$user['id'], $user['role']);
?>
<!doctype html><html lang="fr"><meta charset="utf-8"><title>Helpdesk</title><body>
<h1>Helpdesk</h1><p>Bonjour <?= e($user['firstname']) ?> <?= e($user['lastname']) ?> — <a href="logout.php">Déconnexion</a></p>
<?php if ($message): ?><p><?= e($message) ?></p><?php endif; ?>
<h2>Créer un ticket</h2><form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="create">
<label>Titre <input name="title" required maxlength="180"></label><br><label>Description <textarea name="description" required minlength="10"></textarea></label><br>
<label>Priorité <select name="priority"><option value="low">Basse</option><option value="normal" selected>Normale</option><option value="high">Haute</option><option value="urgent">Urgente</option></select></label><button>Créer</button></form>
<h2>Tickets</h2><?php foreach ($tickets as $ticket): ?><article><h3>#<?= (int)$ticket['id'] ?> — <?= e($ticket['title']) ?></h3><p><?= e($ticket['description']) ?></p><p><?= e($ticket['priority']) ?> / <?= e($ticket['status']) ?></p>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?= (int)$ticket['id'] ?>"><button>Supprimer</button></form></article><?php endforeach; ?>
</body></html>
