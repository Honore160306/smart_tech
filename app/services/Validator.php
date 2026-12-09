<?php
class Validator {

  public static function nettoyerTelephone($tel) {
    return preg_replace('/\s+/', '', trim((string)$tel));
  }

  public static function validerInscription(array $entrees, ?UserRepository $repo = null) {
    $erreurs = [
      'nom' => '', 'prenom' => '', 'email' => '',
      'password' => '', 'confirm_password' => '', 'telephone' => '',
      'adresse' => '', 'id_role' => ''
    ];

    $valeurs = [
      'nom' => trim((string)($entrees['nom'] ?? '')),
      'prenom' => trim((string)($entrees['prenom'] ?? '')),
      'email' => trim((string)($entrees['email'] ?? '')),
      'telephone' => self::nettoyerTelephone($entrees['telephone'] ?? ''),
      'adresse' => trim((string)($entrees['adresse'] ?? '')),
      'id_role' => (string)($entrees['id_role'] ?? '1'),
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

    if (mb_strlen($valeurs['adresse']) < 3) $erreurs['adresse'] = "L'adresse doit contenir au moins 3 caractères.";

    // N'accepte que 1 (UTILISATEUR) ou 2 (GESTIONNAIRE), jamais 3 (ADMINISTRATEUR)
    if (!in_array($valeurs['id_role'], ['1', '2'], true)) {
      $erreurs['id_role'] = "Rôle invalide.";
    }

    if ($repo && $erreurs['email'] === '' && $repo->emailExiste($valeurs['email'])) {
      $erreurs['email'] = "Cet email est déjà utilisé.";
    }

    $ok = true;
    foreach ($erreurs as $msg) { if ($msg !== '') { $ok = false; break; } }

    return ['ok' => $ok, 'errors' => $erreurs, 'values' => $valeurs];
  }

  public static function validerProduit(array $entrees, CategoryRepository $catRepo) {
    $erreurs = [
      'nom' => '',
      'marque' => '',
      'description' => '',
      'prix' => '',
      'stock' => '',
      'id_category' => '',
      'image' => ''
    ];

    $valeurs = [
      'nom' => trim((string)($entrees['nom'] ?? '')),
      'marque' => trim((string)($entrees['marque'] ?? '')),
      'description' => trim((string)($entrees['description'] ?? '')),
      'prix' => trim((string)($entrees['prix'] ?? '')),
      'stock' => trim((string)($entrees['stock'] ?? '')),
      'id_category' => trim((string)($entrees['id_category'] ?? '')),
      'image' => trim((string)($entrees['image'] ?? ''))
    ];

    if ($valeurs['nom'] === '') {
      $erreurs['nom'] = "Le nom du produit est obligatoire.";
    } elseif (mb_strlen($valeurs['nom']) < 2 || mb_strlen($valeurs['nom']) > 150) {
      $erreurs['nom'] = "Le nom doit contenir entre 2 et 150 caractères.";
    }

    if (mb_strlen($valeurs['marque']) > 100) {
      $erreurs['marque'] = "La marque ne doit pas dépasser 100 caractères.";
    }

    if (mb_strlen($valeurs['description']) > 2000) {
      $erreurs['description'] = "La description ne doit pas dépasser 2000 caractères.";
    }

    $prixNettoye = str_replace([' ', "\xc2\xa0", ','], ['', '', '.'], $valeurs['prix']);
    $prixNombre = null;
    if ($valeurs['prix'] === '') {
      $erreurs['prix'] = "Le prix est obligatoire.";
    } elseif (!is_numeric($prixNettoye)) {
      $erreurs['prix'] = "Le prix doit être un nombre valide.";
    } else {
      $prixNombre = (float)$prixNettoye;
      if ($prixNombre <= 0) {
        $erreurs['prix'] = "Le prix doit être strictement supérieur à 0.";
      }
    }

    $stockNombre = null;
    if ($valeurs['stock'] === '') {
      $erreurs['stock'] = "Le stock est obligatoire.";
    } elseif (filter_var($valeurs['stock'], FILTER_VALIDATE_INT) === false) {
      $erreurs['stock'] = "Le stock doit être un nombre entier.";
    } else {
      $stockNombre = (int)$valeurs['stock'];
      if ($stockNombre < 0) {
        $erreurs['stock'] = "Le stock ne peut pas être négatif.";
      }
    }

    $idCategory = 0;
    if ($valeurs['id_category'] === '' || !ctype_digit($valeurs['id_category']) || (int)$valeurs['id_category'] <= 0) {
      $erreurs['id_category'] = "Veuillez sélectionner une catégorie valide.";
    } else {
      $idCategory = (int)$valeurs['id_category'];
      if (!$catRepo->trouverParId($idCategory)) {
        $erreurs['id_category'] = "La catégorie sélectionnée n'existe pas.";
      }
    }

    if ($valeurs['image'] !== '') {
      if (mb_strlen($valeurs['image']) > 255) {
        $erreurs['image'] = "Le nom de l'image ne doit pas dépasser 255 caractères.";
      } elseif (strpos($valeurs['image'], '..') !== false) {
        $erreurs['image'] = "Le chemin de l'image est invalide.";
      }
    }

    $ok = true;
    foreach ($erreurs as $msg) {
      if ($msg !== '') {
        $ok = false;
        break;
      }
    }

    $donnees = [
      'nom' => $valeurs['nom'],
      'marque' => $valeurs['marque'],
      'description' => $valeurs['description'],
      'prix' => $prixNombre ?? 0,
      'stock' => $stockNombre ?? 0,
      'id_category' => $idCategory,
      'image' => $valeurs['image']
    ];

    return [
      'ok' => $ok,
      'errors' => $erreurs,
      'values' => $valeurs,
      'data' => $donnees
    ];
  }

  public static function validerCategorie(array $entrees, CategoryRepository $catRepo, $excludeId = null) {
    $erreurs = ['nom' => ''];
    $valeurs = ['nom' => trim((string)($entrees['nom'] ?? ''))];

    if ($valeurs['nom'] === '') {
      $erreurs['nom'] = "Le nom de la catégorie est obligatoire.";
    } elseif (mb_strlen($valeurs['nom']) < 2 || mb_strlen($valeurs['nom']) > 100) {
      $erreurs['nom'] = "Le nom de la catégorie doit contenir entre 2 et 100 caractères.";
    } elseif ($catRepo->nomExiste($valeurs['nom'], $excludeId)) {
      $erreurs['nom'] = "Cette catégorie existe déjà.";
    }

    return [
      'ok' => $erreurs['nom'] === '',
      'errors' => $erreurs,
      'values' => $valeurs
    ];
  }

  public static function validerClient(array $entrees) {
    $erreurs = [
      'nom' => '',
      'prenom' => '',
      'email' => '',
      'telephone' => '',
      'adresse' => '',
    ];

    $valeurs = [
      'nom' => trim((string)($entrees['nom'] ?? '')),
      'prenom' => trim((string)($entrees['prenom'] ?? '')),
      'email' => trim((string)($entrees['email'] ?? '')),
      'telephone' => self::nettoyerTelephone($entrees['telephone'] ?? ''),
      'adresse' => trim((string)($entrees['adresse'] ?? '')),
    ];

    if ($valeurs['nom'] === '') {
      $erreurs['nom'] = "Le nom est obligatoire.";
    } elseif (mb_strlen($valeurs['nom']) < 2 || mb_strlen($valeurs['nom']) > 100) {
      $erreurs['nom'] = "Le nom doit contenir entre 2 et 100 caractères.";
    }

    if ($valeurs['prenom'] === '') {
      $erreurs['prenom'] = "Le prénom est obligatoire.";
    } elseif (mb_strlen($valeurs['prenom']) < 2 || mb_strlen($valeurs['prenom']) > 100) {
      $erreurs['prenom'] = "Le prénom doit contenir entre 2 et 100 caractères.";
    }

    if ($valeurs['email'] === '') {
      $erreurs['email'] = "L'email est obligatoire.";
    } elseif (!filter_var($valeurs['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($valeurs['email']) > 150) {
      $erreurs['email'] = "L'email n'est pas valide (ex: nom@domaine.com).";
    }

    $tel = $valeurs['telephone'];
    if ($tel === '') {
      $erreurs['telephone'] = "Le téléphone est obligatoire.";
    } elseif (strlen($tel) < 8 || strlen($tel) > 15) {
      $erreurs['telephone'] = "Le téléphone doit contenir entre 8 et 15 chiffres.";
    } elseif (!preg_match('/^[0-9]+$/', $tel)) {
      $erreurs['telephone'] = "Le téléphone ne doit contenir que des chiffres.";
    }

    if ($valeurs['adresse'] === '') {
      $erreurs['adresse'] = "L'adresse est obligatoire.";
    } elseif (mb_strlen($valeurs['adresse']) < 3 || mb_strlen($valeurs['adresse']) > 255) {
      $erreurs['adresse'] = "L'adresse doit contenir entre 3 et 255 caractères.";
    }

    $ok = true;
    foreach ($erreurs as $msg) {
      if ($msg !== '') {
        $ok = false;
        break;
      }
    }

    return [
      'ok' => $ok,
      'errors' => $erreurs,
      'values' => $valeurs,
    ];
  }
}
