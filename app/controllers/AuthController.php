<?php
class AuthController {

  public static function afficherConnexion() {
    Flight::render('auth/login', [
      'email' => '',
      'erreur' => ''
    ]);
  }

  public static function traiterConnexion() {
    $req = Flight::request();
    $email = trim((string)$req->data->email);
    $motDePasse = (string)$req->data->password;

    // Bloque temporairement si le nombre maximal d'échecs est atteint
    $bloqueJusqua = $_SESSION['login_bloque_jusqua'] ?? 0;
    if (time() < $bloqueJusqua) {
      $reste = $bloqueJusqua - time();
      Flight::render('auth/login', [
        'email' => $email,
        'erreur' => "Trop de tentatives. Réessayez dans {$reste} secondes."
      ]);
      return;
    }

    try {
      $repo = new UserRepository(Flight::db());
      $utilisateur = $repo->trouverParEmail($email);

      // Vérifie le mot de passe haché et renvoie un message neutre identique
      if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        $_SESSION['login_echecs'] = ($_SESSION['login_echecs'] ?? 0) + 1;
        if ($_SESSION['login_echecs'] >= 5) {
          $_SESSION['login_bloque_jusqua'] = time() + 60;
          $_SESSION['login_echecs'] = 0;
        }
        Flight::render('auth/login', [
          'email' => $email,
          'erreur' => 'E-mail ou mot de passe incorrect'
        ]);
        return;
      }

      // Réinitialise les échecs et enregistre l'utilisateur en session
      unset($_SESSION['login_echecs'], $_SESSION['login_bloque_jusqua']);
      session_regenerate_id(true);
      $_SESSION['utilisateur'] = [
        'id' => (int)$utilisateur['id'],
        'nom' => $utilisateur['nom'],
        'prenom' => $utilisateur['prenom'],
        'email' => $utilisateur['email'],
        'id_role' => (int)$utilisateur['id_role'],
        'role' => $utilisateur['role_nom']
      ];

      Flight::redirect('/accueil');
    } catch (Throwable $e) {
      // Message clair sans trace technique en cas d'erreur serveur
      Flight::render('auth/login', [
        'email' => $email,
        'erreur' => 'Une erreur est survenue. Veuillez réessayer.'
      ]);
    }
  }

  public static function afficherInscription() {
    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
      'success' => false,
      'globalError' => ''
    ]);
  }

  public static function validerInscriptionAjax() {
    header('Content-Type: application/json; charset=utf-8');

    try {
      $pdo  = Flight::db();
      $repo = new UserRepository($pdo);
      $req  = Flight::request();

      $entrees = [
        'nom' => $req->data->nom,
        'prenom' => $req->data->prenom,
        'email' => $req->data->email,
        'password' => $req->data->password,
        'confirm_password' => $req->data->confirm_password,
        'telephone' => $req->data->telephone,
      ];

      $res = Validator::validerInscription($entrees, $repo);

      Flight::json([
        'ok' => $res['ok'],
        'errors' => $res['errors'],
        'values' => $res['values'],
      ]);
    } catch (Throwable $e) {
      http_response_code(500);
      Flight::json([
        'ok' => false,
        'errors' => ['_global' => 'Erreur serveur lors de la validation.'],
        'values' => []
      ]);
    }
  }

  public static function traiterInscription() {
    $pdo  = Flight::db();
    $repo = new UserRepository($pdo);
    $svc  = new UserService($repo);
    $req  = Flight::request();

    $entrees = [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'password' => $req->data->password,
      'confirm_password' => $req->data->confirm_password,
      'telephone' => $req->data->telephone,
    ];

    $res = Validator::validerInscription($entrees, $repo);

    if ($res['ok']) {
      try {
        $svc->inscrire($res['values'], (string)$entrees['password']);
        Flight::render('auth/register', [
          'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>''],
          'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>''],
          'success' => true,
          'globalError' => ''
        ]);
      } catch (Throwable $e) {
        // Message clair sans trace technique en cas d'erreur serveur
        Flight::render('auth/register', [
          'values' => $res['values'],
          'errors' => $res['errors'],
          'success' => false,
          'globalError' => "Une erreur est survenue lors de l'inscription. Veuillez réessayer."
        ]);
      }
      return;
    }

    Flight::render('auth/register', [
      'values' => $res['values'],
      'errors' => $res['errors'],
      'success' => false,
      'globalError' => ''
    ]);
  }
}
