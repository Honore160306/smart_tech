<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';

Flight::route('GET /', function () {
  Flight::redirect('/connexion');
});

Flight::route('GET /connexion', ['AuthController', 'afficherConnexion']);
Flight::route('POST /connexion', ['AuthController', 'traiterConnexion']);
Flight::route('POST /deconnexion', ['AuthController', 'deconnecter']);

Flight::route('GET /inscription', ['AuthController', 'afficherInscription']);
Flight::route('POST /inscription', ['AuthController', 'traiterInscription']);
Flight::route('POST /api/valider/inscription', ['AuthController', 'validerInscriptionAjax']);

Flight::route('GET /accueil', function () {
  if (empty($_SESSION['utilisateur'])) {
    Flight::redirect('/connexion');
    return;
  }
  $u = $_SESSION['utilisateur'];
  echo '<h1>Bienvenue ' . htmlspecialchars($u['prenom'] . ' ' . $u['nom'], ENT_QUOTES, 'UTF-8') . '</h1>';
  echo '<p>Rôle : ' . htmlspecialchars($u['role'], ENT_QUOTES, 'UTF-8') . '</p>';
  echo '<form method="post" action="/deconnexion"><button type="submit">Se déconnecter</button></form>';
});
