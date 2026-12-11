<?php
class ProductController {

  private static function televerserImage(array $fichier) {
    $erreur = $fichier['error'] ?? UPLOAD_ERR_NO_FILE;
    if ($erreur === UPLOAD_ERR_NO_FILE) return null;
    if ($erreur !== UPLOAD_ERR_OK || !isset($fichier['tmp_name']) ||
        !is_uploaded_file($fichier['tmp_name']) || ($fichier['size'] ?? 0) > 5 * 1024 * 1024) {
      throw new RuntimeException('Image invalide ou trop volumineuse (5 Mo maximum).');
    }

    $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $type = (new finfo(FILEINFO_MIME_TYPE))->file($fichier['tmp_name']);
    if (!isset($types[$type]) || !getimagesize($fichier['tmp_name'])) {
      throw new RuntimeException('Choisissez une image JPG, PNG ou WEBP valide.');
    }

    $nom = bin2hex(random_bytes(16)) . '.' . $types[$type];
    $chemin = dirname(__DIR__, 2) . '/public/assets/images/' . $nom;
    if (!move_uploaded_file($fichier['tmp_name'], $chemin)) {
      throw new RuntimeException("L'image n'a pas pu être enregistrée.");
    }
    return $nom;
  }

  public static function lister() {
    if (!AuthService::exigerConsultation()) {
      return;
    }

    $pdo = Flight::db();
    $prodRepo = new ProductRepository($pdo);
    $catRepo = new CategoryRepository($pdo);

    $req = Flight::request();
    $catParam = $req->query->categorie ?? null;
    $categorieActive = ($catParam !== null && ctype_digit((string)$catParam) && (int)$catParam > 0)
      ? (int)$catParam
      : null;
    $recherche = trim((string)($req->query->q ?? ''));

    $trisAutorises = ['id', 'nom', 'marque', 'categorie', 'prix', 'stock'];
    $tri = (string)($req->query->tri ?? 'id');
    if (!in_array($tri, $trisAutorises, true)) {
      $tri = 'id';
    }
    $ordre = (strtolower((string)($req->query->ordre ?? 'desc')) === 'asc') ? 'asc' : 'desc';

    $criteres = [
      'categorie' => $categorieActive,
      'q' => $recherche,
      'tri' => $tri,
      'ordre' => $ordre,
    ];

    $page = Paginator::lirePage($req->query->page ?? null);
    $resultat = $prodRepo->listerPagine($criteres, $page, 5);
    $categories = $catRepo->listerToutes();

    Flight::render('products/index', [
      'titre' => 'Produits - SmartTech',
      'produits' => $resultat['items'],
      'pagination' => $resultat,
      'categories' => $categories,
      'categorieActive' => $categorieActive,
      'filtres' => [
        'q' => $recherche,
        'categorie' => $categorieActive !== null ? (string)$categorieActive : '',
      ],
      'tri' => $tri,
      'ordre' => $ordre,
      'filtresActifs' => ($recherche !== '' || $categorieActive !== null),
      'peutEditer' => AuthService::peutGererProduits(),
      'flash' => AuthService::recupererFlash(),
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function afficherDetail($id) {
    if (!AuthService::exigerConsultation()) {
      return;
    }

    $pdo = Flight::db();
    $prodRepo = new ProductRepository($pdo);
    $produit = $prodRepo->trouverParId((int)$id);

    if (!$produit) {
      AuthService::rendreErreur(404, 'Produit introuvable', "Le produit demandé n'existe pas ou n'est plus disponible.");
      return;
    }

    Flight::render('products/show', [
      'titre' => $produit['nom'] . ' - SmartTech',
      'produit' => $produit,
      'peutEditer' => AuthService::peutGererProduits(),
      'flash' => AuthService::recupererFlash(),
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function afficherCreation() {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut créer un produit.")) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $categories = $catRepo->listerToutes();

    Flight::render('products/form', [
      'titre' => 'Nouveau produit - SmartTech',
      'mode' => 'creation',
      'produitId' => null,
      'categories' => $categories,
      'values' => [
        'nom' => '',
        'marque' => '',
        'description' => '',
        'prix' => '',
        'stock' => '0',
        'id_category' => '',
        'image' => ''
      ],
      'errors' => [
        'nom' => '',
        'marque' => '',
        'description' => '',
        'prix' => '',
        'stock' => '',
        'id_category' => '',
        'image' => ''
      ],
      'globalError' => '',
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function traiterCreation() {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut créer un produit.")) {
      return;
    }

    $pdo = Flight::db();
    $prodRepo = new ProductRepository($pdo);
    $catRepo = new CategoryRepository($pdo);
    $req = Flight::request();

    $entrees = [
      'nom' => $req->data->nom,
      'marque' => $req->data->marque,
      'description' => $req->data->description,
      'prix' => $req->data->prix,
      'stock' => $req->data->stock,
      'id_category' => $req->data->id_category,
      'image' => ''
    ];

    $res = Validator::validerProduit($entrees, $catRepo);
    if ($res['ok']) {
      try {
        $res['data']['image'] = self::televerserImage($_FILES['image'] ?? []) ?? '';
      } catch (RuntimeException $e) {
        $res['errors']['image'] = $e->getMessage();
        $res['ok'] = false;
      }
    }

    if ($res['ok']) {
      try {
        $nouvelId = $prodRepo->creer($res['data']);
        AuthService::definirFlash('success', 'Produit créé avec succès.');
        Flight::redirect('/produits/' . $nouvelId);
        return;
      } catch (Throwable $e) {
        AuthService::definirStatut(500);
        $categories = $catRepo->listerToutes();
        Flight::render('products/form', [
          'titre' => 'Nouveau produit - SmartTech',
          'mode' => 'creation',
          'produitId' => null,
          'categories' => $categories,
          'values' => $res['values'],
          'errors' => $res['errors'],
          'globalError' => "Une erreur est survenue lors de l'enregistrement du produit.",
          'utilisateur' => AuthService::utilisateurConnecte()
        ]);
        return;
      }
    }

    AuthService::definirStatut(422);
    $categories = $catRepo->listerToutes();
    Flight::render('products/form', [
      'titre' => 'Nouveau produit - SmartTech',
      'mode' => 'creation',
      'produitId' => null,
      'categories' => $categories,
      'values' => $res['values'],
      'errors' => $res['errors'],
      'globalError' => 'Veuillez corriger les erreurs dans le formulaire.',
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function afficherModification($id) {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut modifier un produit.")) {
      return;
    }

    $pdo = Flight::db();
    $prodRepo = new ProductRepository($pdo);
    $catRepo = new CategoryRepository($pdo);

    $produit = $prodRepo->trouverParId((int)$id);
    if (!$produit) {
      AuthService::rendreErreur(404, 'Produit introuvable', "Le produit demandé n'existe pas.");
      return;
    }

    $categories = $catRepo->listerToutes();

    Flight::render('products/form', [
      'titre' => 'Modifier ' . $produit['nom'] . ' - SmartTech',
      'mode' => 'modification',
      'produitId' => (int)$produit['id'],
      'categories' => $categories,
      'values' => [
        'nom' => (string)$produit['nom'],
        'marque' => (string)($produit['marque'] ?? ''),
        'description' => (string)($produit['description'] ?? ''),
        'prix' => (string)$produit['prix'],
        'stock' => (string)$produit['stock'],
        'id_category' => (string)$produit['id_category'],
        'image' => (string)($produit['image'] ?? '')
      ],
      'errors' => [
        'nom' => '',
        'marque' => '',
        'description' => '',
        'prix' => '',
        'stock' => '',
        'id_category' => '',
        'image' => ''
      ],
      'globalError' => '',
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function traiterModification($id) {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut modifier un produit.")) {
      return;
    }

    $pdo = Flight::db();
    $prodRepo = new ProductRepository($pdo);
    $catRepo = new CategoryRepository($pdo);

    $produit = $prodRepo->trouverParId((int)$id);
    if (!$produit) {
      AuthService::rendreErreur(404, 'Produit introuvable', "Le produit demandé n'existe pas.");
      return;
    }

    $req = Flight::request();
    $entrees = [
      'nom' => $req->data->nom,
      'marque' => $req->data->marque,
      'description' => $req->data->description,
      'prix' => $req->data->prix,
      'stock' => $req->data->stock,
      'id_category' => $req->data->id_category,
      'image' => ''
    ];

    $res = Validator::validerProduit($entrees, $catRepo);
    if ($res['ok']) {
      try {
        $res['data']['image'] = self::televerserImage($_FILES['image'] ?? [])
          ?? (string)($produit['image'] ?? '');
      } catch (RuntimeException $e) {
        $res['errors']['image'] = $e->getMessage();
        $res['ok'] = false;
      }
    }

    if ($res['ok']) {
      try {
        $prodRepo->modifier((int)$id, $res['data']);
        AuthService::definirFlash('success', 'Produit modifié avec succès.');
        Flight::redirect('/produits/' . (int)$id);
        return;
      } catch (Throwable $e) {
        AuthService::definirStatut(500);
        $categories = $catRepo->listerToutes();
        Flight::render('products/form', [
          'titre' => 'Modifier ' . $produit['nom'] . ' - SmartTech',
          'mode' => 'modification',
          'produitId' => (int)$id,
          'categories' => $categories,
          'values' => $res['values'],
          'errors' => $res['errors'],
          'globalError' => "Une erreur est survenue lors de la modification du produit.",
          'utilisateur' => AuthService::utilisateurConnecte()
        ]);
        return;
      }
    }

    AuthService::definirStatut(422);
    $categories = $catRepo->listerToutes();
    Flight::render('products/form', [
      'titre' => 'Modifier ' . $produit['nom'] . ' - SmartTech',
      'mode' => 'modification',
      'produitId' => (int)$id,
      'categories' => $categories,
      'values' => $res['values'],
      'errors' => $res['errors'],
      'globalError' => 'Veuillez corriger les erreurs dans le formulaire.',
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function supprimer($id) {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire ou un administrateur peut supprimer un produit.")) {
      return;
    }

    $prodRepo = new ProductRepository(Flight::db());
    $produit = $prodRepo->trouverParId((int)$id);
    if (!$produit) {
      AuthService::rendreErreur(404, 'Produit introuvable', "Le produit demandé n'existe pas.");
      return;
    }

    $prodRepo->supprimer((int)$id);
    AuthService::definirFlash('success', 'Produit déplacé dans la corbeille (suppression logique).');
    Flight::redirect('/produits');
  }

  public static function supprimerDefinitivement($id) {
    if (!AuthService::exigerRole(['ADMINISTRATEUR'], "Accès refusé : la suppression définitive est réservée à l'administrateur.")) {
      return;
    }

    $prodRepo = new ProductRepository(Flight::db());
    $produit = $prodRepo->trouverParId((int)$id, true);
    $retourCorbeille = (Flight::request()->data->from === 'corbeille');

    if (!$produit) {
      AuthService::rendreErreur(404, 'Produit introuvable', "Le produit demandé n'existe pas.");
      return;
    }

    $nbLignes = $prodRepo->compterLignesCommande((int)$id);
    if ($nbLignes > 0) {
      AuthService::definirFlash('danger', "Suppression définitive bloquée : ce produit figure dans {$nbLignes} ligne(s) de commande.");
      Flight::redirect($retourCorbeille ? '/corbeille' : '/produits/' . (int)$id);
      return;
    }

    try {
      $prodRepo->supprimerDefinitivement((int)$id);
      AuthService::definirFlash('success', 'Produit supprimé définitivement.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/produits');
    } catch (Throwable $e) {
      AuthService::definirFlash('danger', 'Impossible de supprimer définitivement ce produit.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/produits/' . (int)$id);
    }
  }
}
