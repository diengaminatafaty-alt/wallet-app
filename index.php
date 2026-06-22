<?php

declare(strict_types=1);

require_once __DIR__ . '/vendor/autoload.php';

use App\Config\Database;
use App\Controller\WalletController;

// Initialisation de la connexion DB
$db = Database::getInstance()->getConnection();

// Instanciation du contrôleur
$controller = new WalletController($db);

// Router simple basé sur la méthode HTTP et l'action
$action = $_GET['action'] ?? 'index';
$method = $_SERVER['REQUEST_METHOD'];

match (true) {
    $action === 'index'                          => $controller->index(),
    $action === 'create'  && $method === 'POST'  => $controller->create(),
    $action === 'deposit' && $method === 'POST'  => $controller->deposit(),
    $action === 'withdraw'&& $method === 'POST'  => $controller->withdraw(),
    default                                      => $controller->index(),
};
