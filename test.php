<?php

require_once 'vendor/autoload.php';

use App\Config\Database;

try {
    $db = Database::getInstance()->getConnection();
    echo "Connexion OK";
} catch (Exception $e) {
    echo $e->getMessage();
}