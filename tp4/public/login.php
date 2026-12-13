<?php
require_once __DIR__ . '/_init.php';
use App\Repositories\UserRepository;
use App\Services\AuthService;
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verifyCsrf();
    $auth = new AuthService(new UserRepository());
    $user = $auth->authenticate($_POST['email'] ?? '', $_POST['password'] ?? '');
    if ($user) {
        session_regenerate_id(true);
        $_SESSION['user'] = ['id'=>(int)$user['id'],'firstname'=>$user['firstname'],'lastname'=>$user['lastname'],'email'=>$user['email'],'role'=>$user['role']];
        header('Location: index.php'); exit;
    }
    $error = 'Identifiants incorrects.';
}
?>
<!doctype html><html lang="fr"><meta charset="utf-8"><title>Connexion Helpdesk</title><body>
<h1>Connexion</h1><?php if ($error): ?><p><?= e($error) ?></p><?php endif; ?>
<form method="post"><input type="hidden" name="csrf_token" value="<?= e(csrfToken()) ?>">
<label>E-mail <input type="email" name="email" required></label><br>
<label>Mot de passe <input type="password" name="password" required></label><br><button>Se connecter</button></form></body></html>
