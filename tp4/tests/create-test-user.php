<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Repositories\UserRepository;
$email = $argv[1] ?? 'demo@helpdesk.local';
$password = $argv[2] ?? 'Demo123!';
$id = (new UserRepository())->create(['firstname'=>'Demo','lastname'=>'Utilisateur','email'=>$email,'password'=>password_hash($password, PASSWORD_DEFAULT),'role'=>'admin']);
echo "Utilisateur créé : $email (id=$id). Mot de passe fourni : $password" . PHP_EOL;
