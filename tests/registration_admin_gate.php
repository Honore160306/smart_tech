<?php
class Flight {
  public static $pdo;
  public static $request;
  public static $view;
  public static $redirect;
  public static $json;
  public static function db() { return self::$pdo; }
  public static function request() { return self::$request; }
  public static function render($view, $data = []) { self::$view = $view; }
  public static function redirect($url) { self::$redirect = $url; }
  public static function json($data) { self::$json = $data; }
}

require __DIR__ . '/../app/repositories/UserRepository.php';
require __DIR__ . '/../app/services/UserService.php';
require __DIR__ . '/../app/services/Validator.php';
require __DIR__ . '/../app/controllers/AuthController.php';

session_start();
Flight::$pdo = new PDO('sqlite::memory:');
Flight::$pdo->exec('CREATE TABLE role (id INTEGER PRIMARY KEY, nom TEXT)');
Flight::$pdo->exec('CREATE TABLE user (id INTEGER PRIMARY KEY, nom TEXT, prenom TEXT, email TEXT, mot_de_passe TEXT, telephone TEXT, adresse TEXT, id_role INTEGER)');
Flight::$pdo->exec("INSERT INTO role VALUES (1, 'UTILISATEUR'), (3, 'ADMINISTRATEUR')");
$hash = password_hash('admin-password', PASSWORD_DEFAULT);
Flight::$pdo->prepare('INSERT INTO user VALUES (1, ?, ?, ?, ?, ?, ?, ?)')->execute(['Admin', 'A', 'admin@example.com', $hash, '', '', 3]);
Flight::$pdo->prepare('INSERT INTO user VALUES (2, ?, ?, ?, ?, ?, ?, ?)')->execute(['User', 'U', 'user@example.com', password_hash('user-password', PASSWORD_DEFAULT), '', '', 1]);
Flight::$request = (object)['data' => (object)['email' => 'admin@example.com', 'password' => 'admin-password']];

$_SESSION = [];
AuthController::afficherInscription();
if (Flight::$view !== 'auth/admin-registration') throw new RuntimeException('Inscription accessible sans contrôle admin.');

AuthController::traiterInscription();
if (Flight::$redirect !== '/inscription') throw new RuntimeException('La soumission directe a contourné le contrôle admin.');

AuthController::validerInscriptionAjax();
if (Flight::$json['ok'] !== false || http_response_code() !== 403) throw new RuntimeException('La validation AJAX est accessible sans autorisation.');

Flight::$request->data->password = 'incorrect';
AuthController::verifierAccesInscription();
if (!empty($_SESSION['inscription_autorisee'])) throw new RuntimeException('Un mot de passe incorrect a été accepté.');

Flight::$request->data->email = 'user@example.com';
Flight::$request->data->password = 'user-password';
AuthController::verifierAccesInscription();
if (!empty($_SESSION['inscription_autorisee'])) throw new RuntimeException('Un compte non administrateur a été accepté.');

Flight::$request->data->email = 'admin@example.com';
Flight::$request->data->password = 'admin-password';
AuthController::verifierAccesInscription();
if (empty($_SESSION['inscription_autorisee'])) throw new RuntimeException('Les identifiants admin valides ont été refusés.');

echo "OK : l’inscription exige les identifiants administrateur.\n";
