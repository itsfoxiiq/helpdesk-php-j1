<?php
require_once __DIR__ . '/../vendor/autoload.php';
use App\Database\Database;
Database::getConnection();
echo "Connexion MySQL réussie." . PHP_EOL;
