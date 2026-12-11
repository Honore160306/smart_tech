<?php
class AuthService {

  public static function utilisateurConnecte() {
    return $_SESSION['utilisateur'] ?? null;
  }

  public static function estConnecte() {
    return !empty($_SESSION['utilisateur']) && !self::estVisiteur();
  }

  public static function estVisiteur() {
    return isset($_SESSION['utilisateur']['role']) && $_SESSION['utilisateur']['role'] === 'VISITEUR';
  }

  public static function aRole(array $rolesAutorises) {
    $u = self::utilisateurConnecte();
    if (!$u || empty($u['role'])) {
      return false;
    }
    return in_array($u['role'], $rolesAutorises, true);
  }

  public static function peutGererProduits() {
    return self::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR']);
  }

  public static function peutGererClients() {
    return self::aRole(['UTILISATEUR', 'ADMINISTRATEUR']);
  }

  public static function estAdmin() {
    return self::aRole(['ADMINISTRATEUR']);
  }

  public static function exigerConnexion() {
    if (!self::estConnecte()) {
      self::definirFlash('warning', 'Veuillez vous connecter pour accéder à cette page.');
      Flight::redirect('/connexion');
      return false;
    }
    return true;
  }

  public static function exigerConsultation() {
    return self::estVisiteur() || self::exigerConnexion();
  }

  public static function definirStatut($code) {
    $code = (int)$code;
    Flight::response()->status($code);
    if (PHP_SAPI !== 'cli' && !headers_sent()) {
      http_response_code($code);
    }
  }

  public static function rendreErreur($code, $titre, $message) {
    $code = (int)$code;
    self::definirStatut($code);
    $vue = ($code === 403) ? 'errors/403' : 'errors/404';
    Flight::render($vue, [
      'titre' => $titre,
      'message' => $message,
      'utilisateur' => self::utilisateurConnecte()
    ]);
  }

  public static function exigerRole(array $rolesAutorises, $message = "Accès refusé : vous n'avez pas les droits nécessaires pour effectuer cette action.") {
    if (!self::exigerConnexion()) {
      return false;
    }
    if (!self::aRole($rolesAutorises)) {
      self::rendreErreur(403, 'Accès refusé (403)', $message);
      return false;
    }
    return true;
  }

  public static function definirFlash($type, $message) {
    if (!isset($_SESSION['flash']) || !is_array($_SESSION['flash'])) {
      $_SESSION['flash'] = [];
    }
    $_SESSION['flash'][$type] = (string)$message;
  }

  public static function recupererFlash() {
    $flash = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return is_array($flash) ? $flash : [];
  }
}
