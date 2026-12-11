<?php
class Flight {
  public static $redirect;
  public static function redirect($url) { self::$redirect = $url; }
}

require __DIR__ . '/../app/services/AuthService.php';
require __DIR__ . '/../app/controllers/AuthController.php';

session_start();
$_SESSION = [];
AuthController::continuerCommeVisiteur();

if (Flight::$redirect !== '/produits' || !AuthService::estVisiteur()) {
  throw new RuntimeException('Le mode visiteur ne démarre pas correctement.');
}
if (AuthService::estConnecte() || !AuthService::exigerConsultation()) {
  throw new RuntimeException('Le visiteur doit uniquement avoir accès à la consultation.');
}
if (AuthService::exigerConnexion() || AuthService::aRole(['UTILISATEUR', 'GESTIONNAIRE', 'ADMINISTRATEUR'])) {
  throw new RuntimeException('Le visiteur a obtenu des droits de compte.');
}

echo "OK : le visiteur consulte le catalogue sans droits de compte.\n";
