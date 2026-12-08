<?php
class Validator {

  public static function nettoyerTelephone($tel) {
    return preg_replace('/\s+/', '', trim((string)$tel));
  }

  public static function validerInscription(array $entrees, UserRepository $repo = null) {
    $erreurs = [
      'nom' => '', 'prenom' => '', 'email' => '',
      'password' => '', 'confirm_password' => '', 'telephone' => ''
    ];

    $valeurs = [
      'nom' => trim((string)($entrees['nom'] ?? '')),
      'prenom' => trim((string)($entrees['prenom'] ?? '')),
      'email' => trim((string)($entrees['email'] ?? '')),
      'telephone' => self::nettoyerTelephone($entrees['telephone'] ?? ''),
    ];

    $motDePasse = (string)($entrees['password'] ?? '');
    $confirmation = (string)($entrees['confirm_password'] ?? '');

    if (mb_strlen($valeurs['nom']) < 2) $erreurs['nom'] = "Le nom doit contenir au moins 2 caractères.";
    if (mb_strlen($valeurs['prenom']) < 2) $erreurs['prenom'] = "Le prénom doit contenir au moins 2 caractères.";

    if ($valeurs['email'] === '') $erreurs['email'] = "L'email est obligatoire.";
    elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL))
      $erreurs['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";

    if (strlen($motDePasse) < 8) $erreurs['password'] = "Le mot de passe doit contenir au moins 8 caractères.";

    if (strlen($confirmation) < 8) $erreurs['confirm_password'] = "Veuillez confirmer le mot de passe (min 8 caractères).";
    elseif ($motDePasse !== $confirmation) {
      $erreurs['confirm_password'] = "Les mots de passe ne correspondent pas.";
      if ($erreurs['password'] === '') $erreurs['password'] = "Vérifiez le mot de passe et sa confirmation.";
    }

    $tel = $valeurs['telephone'];
    if (strlen($tel) < 8 || strlen($tel) > 15) $erreurs['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
    elseif (!preg_match('/^[0-9]+$/', $tel)) $erreurs['telephone'] = "Le téléphone ne doit contenir que des chiffres.";

    if ($repo && $erreurs['email'] === '' && $repo->emailExiste($valeurs['email'])) {
      $erreurs['email'] = "Cet email est déjà utilisé.";
    }

    $ok = true;
    foreach ($erreurs as $msg) { if ($msg !== '') { $ok = false; break; } }

    return ['ok' => $ok, 'errors' => $erreurs, 'values' => $valeurs];
  }
}
