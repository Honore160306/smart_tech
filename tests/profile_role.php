<?php
class Flight {
  public static $pdo;
  public static $request;
  public static function db() { return self::$pdo; }
  public static function request() { return self::$request; }
  public static function redirect($url) {}
}

require __DIR__ . '/../app/repositories/UserRepository.php';
require __DIR__ . '/../app/services/AuthService.php';
require __DIR__ . '/../app/controllers/ProfileController.php';

session_start();
Flight::$pdo = new PDO('sqlite::memory:');
Flight::$pdo->exec('CREATE TABLE user (id INTEGER PRIMARY KEY, nom TEXT, prenom TEXT, email TEXT, mot_de_passe TEXT, id_role INTEGER)');
Flight::$pdo->exec("INSERT INTO user VALUES (1, 'Nom', 'Prénom', 'user@example.com', 'hash', 1)");
$_SESSION['utilisateur'] = ['id' => 1, 'nom' => 'Nom', 'prenom' => 'Prénom', 'email' => 'user@example.com', 'id_role' => 1, 'role' => 'UTILISATEUR'];
Flight::$request = (object)['data' => new ArrayObject([
  'nom' => 'Nouveau nom', 'prenom' => 'Prénom', 'email' => 'new@example.com', 'id_role' => 3
])];

ProfileController::modifier();
$user = Flight::$pdo->query('SELECT nom, email, id_role FROM user WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
if ($user['nom'] !== 'Nouveau nom' || $user['email'] !== 'new@example.com' || (int)$user['id_role'] !== 1) {
  throw new RuntimeException('Le profil a modifié des données inattendues.');
}

echo "OK : les informations changent, le rôle reste inchangé.\n";
