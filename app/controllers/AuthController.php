<?php
class AuthController {

  public static function afficherConnexion() {
    Flight::render('auth/login', [
      'email' => '',
      'erreur' => '',
      'erreurs' => ['email' => '', 'password' => '']
    ]);
  }

  public static function continuerCommeVisiteur() {
    session_regenerate_id(true);
    $_SESSION = ['utilisateur' => [
      'id' => null,
      'nom' => 'Visiteur',
      'prenom' => 'Visiteur',
      'email' => '',
      'id_role' => 0,
      'role' => 'VISITEUR'
    ]];
    Flight::redirect('/produits');
  }

  public static function traiterConnexion() {
    $req = Flight::request();
    $email = trim((string)$req->data->email);
    $motDePasse = (string)$req->data->password;

    $bloqueJusqua = $_SESSION['login_bloque_jusqua'] ?? 0;
    if (time() < $bloqueJusqua) {
      $reste = $bloqueJusqua - time();
      Flight::render('auth/login', [
        'email' => $email,
        'erreur' => "Trop de tentatives. Réessayez dans {$reste} secondes.",
        'erreurs' => ['email' => '', 'password' => '']
      ]);
      return;
    }

    // Validation serveur des champs avant vérification en base
    $erreurs = ['email' => '', 'password' => ''];
    if ($email === '') {
      $erreurs['email'] = "L'e-mail est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      $erreurs['email'] = "L'e-mail n'est pas valide.";
    }
    if ($motDePasse === '') {
      $erreurs['password'] = "Le mot de passe est obligatoire.";
    }
    if ($erreurs['email'] !== '' || $erreurs['password'] !== '') {
      Flight::render('auth/login', [
        'email' => $email,
        'erreur' => '',
        'erreurs' => $erreurs
      ]);
      return;
    }

    try {
      $repo = new UserRepository(Flight::db());
      $utilisateur = $repo->trouverParEmail($email);

      if (!$utilisateur || !password_verify($motDePasse, $utilisateur['mot_de_passe'])) {
        $_SESSION['login_echecs'] = ($_SESSION['login_echecs'] ?? 0) + 1;
        if ($_SESSION['login_echecs'] >= 5) {
          $_SESSION['login_bloque_jusqua'] = time() + 60;
          $_SESSION['login_echecs'] = 0;
        }
        Flight::render('auth/login', [
          'email' => $email,
          'erreur' => 'E-mail ou mot de passe incorrect',
          'erreurs' => ['email' => '', 'password' => '']
        ]);
        return;
      }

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
      Flight::render('auth/login', [
        'email' => $email,
        'erreur' => 'Une erreur est survenue. Veuillez réessayer.',
        'erreurs' => ['email' => '', 'password' => '']
      ]);
    }
  }

  public static function deconnecter() {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
      $params = session_get_cookie_params();
      setcookie(session_name(), '', time() - 3600, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
    }
    session_destroy();
    Flight::redirect('/connexion');
  }

  public static function afficherInscription() {
    if (empty($_SESSION['inscription_autorisee'])) {
      Flight::render('auth/admin-registration', ['email' => '', 'erreur' => '']);
      return;
    }

    Flight::render('auth/register', [
      'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>'','adresse'=>'','id_role'=>'1'],
      'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>'','adresse'=>'','id_role'=>''],
      'success' => false,
      'globalError' => ''
    ]);
  }

  public static function verifierAccesInscription() {
    $req = Flight::request();
    $email = trim((string)$req->data->email);
    $motDePasse = (string)$req->data->password;
    $bloqueJusqua = $_SESSION['inscription_bloquee_jusqua'] ?? 0;

    if (time() < $bloqueJusqua) {
      Flight::render('auth/admin-registration', [
        'email' => $email,
        'erreur' => 'Trop de tentatives. Réessayez dans ' . ($bloqueJusqua - time()) . ' secondes.'
      ]);
      return;
    }

    try {
      $admin = (new UserRepository(Flight::db()))->trouverParEmail($email);
      if (!$admin || $admin['role_nom'] !== 'ADMINISTRATEUR' ||
          !password_verify($motDePasse, $admin['mot_de_passe'])) {
        $_SESSION['inscription_echecs'] = ($_SESSION['inscription_echecs'] ?? 0) + 1;
        if ($_SESSION['inscription_echecs'] >= 5) {
          $_SESSION['inscription_bloquee_jusqua'] = time() + 60;
          $_SESSION['inscription_echecs'] = 0;
        }
        Flight::render('auth/admin-registration', [
          'email' => $email,
          'erreur' => 'Identifiants administrateur incorrects.'
        ]);
        return;
      }

      unset($_SESSION['inscription_echecs'], $_SESSION['inscription_bloquee_jusqua']);
      session_regenerate_id(true);
      $_SESSION['inscription_autorisee'] = true;
      Flight::redirect('/inscription');
    } catch (Throwable $e) {
      Flight::render('auth/admin-registration', [
        'email' => $email,
        'erreur' => 'Impossible de vérifier les identifiants. Réessayez.'
      ]);
    }
  }

  public static function validerInscriptionAjax() {
    if (empty($_SESSION['inscription_autorisee'])) {
      http_response_code(403);
      Flight::json(['ok' => false, 'errors' => ['_global' => 'Accès administrateur requis.'], 'values' => []]);
      return;
    }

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
        'adresse' => $req->data->adresse,
        'id_role' => $req->data->id_role,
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
    if (empty($_SESSION['inscription_autorisee'])) {
      Flight::redirect('/inscription');
      return;
    }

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
      'adresse' => $req->data->adresse,
      'id_role' => $req->data->id_role,
    ];

    $res = Validator::validerInscription($entrees, $repo);

    if ($res['ok']) {
      try {
        $svc->inscrire($res['values'], (string)$entrees['password']);
        Flight::render('auth/register', [
          'values' => ['nom'=>'','prenom'=>'','email'=>'','telephone'=>'','adresse'=>'','id_role'=>'1'],
          'errors' => ['nom'=>'','prenom'=>'','email'=>'','password'=>'','confirm_password'=>'','telephone'=>'','adresse'=>'','id_role'=>''],
          'success' => true,
          'globalError' => ''
        ]);
      } catch (Throwable $e) {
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
