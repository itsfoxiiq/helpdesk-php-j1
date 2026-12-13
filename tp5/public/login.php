<?php
require_once __DIR__ . '/_init.php';

use App\Repositories\UserRepository;
use App\Services\AuthService;

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    try {
        $auth = new AuthService(new UserRepository());
        $user = $auth->authenticate((string)($_POST['email'] ?? ''), (string)($_POST['password'] ?? ''));
        if ($user !== null) {
            session_regenerate_id(true);
            $_SESSION['user'] = [
                'id' => (int)$user['id'], 'firstname' => $user['firstname'],
                'lastname' => $user['lastname'], 'email' => $user['email'], 'role' => $user['role']
            ];
            header('Location: index.php');
            exit;
        }
        $error = 'Identifiants incorrects.';
    } catch (Throwable $e) {
        error_log($e->getMessage());
        $error = 'Connexion impossible pour le moment. Réessaie plus tard.';
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion – Helpdesk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<main class="container min-vh-100 d-flex align-items-center justify-content-center py-4">
    <section class="card shadow-sm w-100" style="max-width: 440px">
        <div class="card-body p-4">
            <h1 class="h3 mb-1">Helpdesk</h1>
            <p class="text-secondary mb-4">Connecte-toi pour accéder à tes tickets.</p>
            <?php if ($error !== ''): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
            <form method="post" action="login.php">
                <input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
                <div class="mb-3">
                    <label class="form-label" for="email">Adresse e-mail</label>
                    <input class="form-control" id="email" type="email" name="email" autocomplete="username" required>
                </div>
                <div class="mb-3">
                    <label class="form-label" for="password">Mot de passe</label>
                    <input class="form-control" id="password" type="password" name="password" autocomplete="current-password" required>
                </div>
                <button class="btn btn-primary w-100" type="submit">Se connecter</button>
            </form>
        </div>
    </section>
</main>
</body>
</html>
