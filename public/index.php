<?php
// Laisse le serveur PHP intégré servir directement les fichiers publics existants.
$uriPath = (string)(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$publicRoot = realpath(__DIR__);
$staticPath = realpath(__DIR__ . $uriPath);
if ($publicRoot && $staticPath && is_file($staticPath)
    && strpos($staticPath, $publicRoot . DIRECTORY_SEPARATOR) === 0) {
    return false;
}

// Démarre la session PHP si elle n'est pas encore active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/bootstrap.php';

Flight::start();
