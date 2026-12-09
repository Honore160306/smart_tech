<?php
class ProfileController {

  public static function afficher() {
    if (!AuthService::exigerConnexion()) return;

    Flight::render('profile/index', [
      'titre' => 'Profil - SmartTech',
      'utilisateur' => AuthService::utilisateurConnecte(),
      'flash' => AuthService::recupererFlash()
    ]);
  }

  public static function modifier() {
    if (!AuthService::exigerConnexion()) return;

    $u = AuthService::utilisateurConnecte();
    $req = Flight::request()->data;
    $nom = trim((string)$req['nom']);
    $prenom = trim((string)$req['prenom']);
    $email = trim((string)$req['email']);

    if (mb_strlen($nom) < 2 || mb_strlen($nom) > 100 ||
        mb_strlen($prenom) < 2 || mb_strlen($prenom) > 100 ||
        !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
      AuthService::definirFlash('danger', 'Veuillez saisir un nom, un prénom et un e-mail valides.');
      Flight::redirect('/profil');
      return;
    }

    try {
      $repo = new UserRepository(Flight::db());
      if ($repo->emailUtiliseParAutre($email, $u['id'])) {
        AuthService::definirFlash('danger', 'Cet e-mail est déjà utilisé.');
        Flight::redirect('/profil');
        return;
      }

      $repo->modifierProfil($u['id'], $nom, $prenom, $email);
      $_SESSION['utilisateur']['nom'] = $nom;
      $_SESSION['utilisateur']['prenom'] = $prenom;
      $_SESSION['utilisateur']['email'] = $email;
      AuthService::definirFlash('success', 'Profil modifié avec succès.');
    } catch (Throwable $e) {
      AuthService::definirFlash('danger', 'Impossible d’enregistrer le profil.');
    }

    Flight::redirect('/profil');
  }

  public static function changerMotDePasse() {
    if (!AuthService::exigerConnexion()) return;

    $u = AuthService::utilisateurConnecte();
    $req = Flight::request()->data;
    $ancien = (string)$req['ancien_mot_de_passe'];
    $nouveau = (string)$req['nouveau_mot_de_passe'];
    $confirmation = (string)$req['confirmation_mot_de_passe'];

    try {
      $repo = new UserRepository(Flight::db());
      $hash = $repo->motDePasse($u['id']);
      if (!$hash || !password_verify($ancien, $hash)) {
        AuthService::definirFlash('danger', 'L’ancien mot de passe est incorrect.');
      } elseif (strlen($nouveau) < 8 || $nouveau !== $confirmation) {
        AuthService::definirFlash('danger', 'Le nouveau mot de passe doit contenir au moins 8 caractères et correspondre à sa confirmation.');
      } else {
        $repo->modifierMotDePasse($u['id'], password_hash($nouveau, PASSWORD_DEFAULT));
        AuthService::definirFlash('success', 'Mot de passe modifié avec succès.');
      }
    } catch (Throwable $e) {
      AuthService::definirFlash('danger', 'Impossible de modifier le mot de passe.');
    }

    Flight::redirect('/profil');
  }
}
