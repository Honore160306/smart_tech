<?php
class OrderController {

  public static function lister() {
    if (!AuthService::exigerConnexion()) {
      return;
    }

    $u = AuthService::utilisateurConnecte();
    $estGestionnaire = AuthService::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR']);
    $repo = new OrderRepository(Flight::db());

    $req = Flight::request();
    $statutsAutorises = ['EN_ATTENTE', 'VALIDEE', 'LIVREE', 'ANNULEE'];
    $statut = trim((string)($req->query->statut ?? ''));
    if (!in_array($statut, $statutsAutorises, true)) {
      $statut = '';
    }

    $dateDebut = trim((string)($req->query->date_debut ?? ''));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateDebut)) {
      $dateDebut = '';
    }

    $dateFin = trim((string)($req->query->date_fin ?? ''));
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFin)) {
      $dateFin = '';
    }

    $recherche = trim((string)($req->query->q ?? ''));

    $trisAutorises = ['id', 'date', 'client', 'employe', 'statut', 'total'];
    $tri = (string)($req->query->tri ?? 'id');
    if (!in_array($tri, $trisAutorises, true)) {
      $tri = 'id';
    }
    $ordre = (strtolower((string)($req->query->ordre ?? 'desc')) === 'asc') ? 'asc' : 'desc';

    $criteres = [
      'q' => $recherche,
      'statut' => $statut,
      'date_debut' => $dateDebut,
      'date_fin' => $dateFin,
      'tri' => $tri,
      'ordre' => $ordre,
    ];

    $page = Paginator::lirePage($req->query->page ?? null);
    $resultat = $repo->listerPagine($estGestionnaire ? null : (int)$u['id'], $criteres, $page, 5);
    $_SESSION['retour_commandes'] = '/commandes';
    $queryString = trim((string)($_SERVER['QUERY_STRING'] ?? ''));
    if ($queryString !== '') {
      $_SESSION['retour_commandes'] .= '?' . $queryString;
    }

    Flight::render('orders/index', [
      'titre' => 'Commandes - SmartTech',
      'commandes' => $resultat['items'],
      'pagination' => $resultat,
      'filtres' => [
        'q' => $recherche,
        'statut' => $statut,
        'date_debut' => $dateDebut,
        'date_fin' => $dateFin,
      ],
      'statutsDisponibles' => $statutsAutorises,
      'tri' => $tri,
      'ordre' => $ordre,
      'filtresActifs' => ($recherche !== '' || $statut !== '' || $dateDebut !== '' || $dateFin !== ''),
      'peutCreer' => !AuthService::aRole(['GESTIONNAIRE']),
      'utilisateur' => $u,
      'flash' => AuthService::recupererFlash()
    ]);
  }

  public static function afficherDetail($id) {
    if (!AuthService::exigerConnexion()) {
      return;
    }

    $u = AuthService::utilisateurConnecte();
    $estGestionnaire = AuthService::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR']);
    $repo = new OrderRepository(Flight::db());
    $commande = $repo->trouverParId((int)$id);

    if (!$commande) {
      AuthService::rendreErreur(404, 'Commande introuvable', "Cette commande n'existe pas.");
      return;
    }

    if (!$estGestionnaire && (int)$commande['id_user'] !== (int)$u['id']) {
      AuthService::rendreErreur(403, 'Accès refusé (403)', "Vous ne pouvez consulter que vos propres commandes.");
      return;
    }

    $estProprietaire = ((int)$commande['id_user'] === (int)$u['id']);
    $estSeulementGestionnaire = AuthService::aRole(['GESTIONNAIRE']);
    $peutModifier = ($commande['statut'] === 'EN_ATTENTE') && !$estSeulementGestionnaire && ($estGestionnaire || $estProprietaire);
    $peutChangerStatut = !$estSeulementGestionnaire && ($estGestionnaire || $estProprietaire);
    $peutSupprimer = !$estSeulementGestionnaire && (AuthService::estAdmin() || $estProprietaire);

    Flight::render('orders/show', [
      'titre' => 'Commande #' . (int)$commande['id'] . ' - SmartTech',
      'commande' => $commande,
      'lignes' => $repo->listerLignes((int)$id),
      'produits' => $peutModifier ? $repo->listerProduits() : [],
      'peutModifier' => $peutModifier,
      'peutChangerStatut' => $peutChangerStatut,
      'peutAnnuler' => $estGestionnaire,
      'peutSupprimer' => $peutSupprimer,
      'utilisateur' => $u,
      'flash' => AuthService::recupererFlash()
    ]);
  }

  private static function verifierDroitCreationCommande() {
    if (!AuthService::exigerConnexion()) {
      return false;
    }
    if (AuthService::aRole(['GESTIONNAIRE'])) {
      AuthService::rendreErreur(403, 'Accès refusé (403)', "Un gestionnaire ne peut pas ajouter une commande.");
      return false;
    }
    return true;
  }

  public static function afficherCreation() {
    if (!self::verifierDroitCreationCommande()) {
      return;
    }

    $repo = new OrderRepository(Flight::db());
    Flight::render('orders/form', [
      'titre' => 'Nouvelle commande - SmartTech',
      'clients' => $repo->listerClients(),
      'produits' => $repo->listerProduits(),
      'idCustomer' => '',
      'lignesSaisies' => [
        ['id_product' => '', 'quantite' => 1],
        ['id_product' => '', 'quantite' => 1]
      ],
      'erreurs' => ['id_customer' => '', 'lignes' => ''],
      'globalError' => '',
      'utilisateur' => AuthService::utilisateurConnecte(),
      'flash' => AuthService::recupererFlash()
    ]);
  }

  public static function traiterCreation() {
    if (!self::verifierDroitCreationCommande()) {
      return;
    }

    $u = AuthService::utilisateurConnecte();
    $repo = new OrderRepository(Flight::db());
    $clients = $repo->listerClients();
    $produits = $repo->listerProduits();

    $req = Flight::request();
    $idCustomer = (int)($req->data->id_customer ?? 0);
    $idsProduits = (array)($req->data->produits ?? []);
    $quantites = (array)($req->data->quantites ?? []);

    $clientValide = false;
    foreach ($clients as $c) {
      if ((int)$c['id'] === $idCustomer) {
        $clientValide = true;
        break;
      }
    }

    $erreurs = [
      'id_customer' => $clientValide ? '' : 'Veuillez choisir un client valide.',
      'lignes' => ''
    ];

    $idsProduitsValides = array_map('intval', array_column($produits, 'id'));
    $lignes = [];
    $lignesSaisies = [];

    foreach ($idsProduits as $i => $pidRaw) {
      $pid = (int)$pidRaw;
      $qteRaw = $quantites[$i] ?? '';
      $qte = (int)$qteRaw;
      $lignesSaisies[] = ['id_product' => (string)$pidRaw, 'quantite' => (string)$qteRaw];

      if ($pid === 0) {
        continue;
      }
      if (!in_array($pid, $idsProduitsValides, true) || $qte < 1) {
        $erreurs['lignes'] = 'Chaque produit choisi doit être valide avec une quantité d\'au moins 1.';
      } else {
        $lignes[] = ['id_product' => $pid, 'quantite' => $qte];
      }
    }

    if ($erreurs['lignes'] === '' && empty($lignes)) {
      $erreurs['lignes'] = 'Veuillez ajouter au moins un produit à la commande.';
    }

    if ($erreurs['id_customer'] !== '' || $erreurs['lignes'] !== '') {
      AuthService::definirStatut(422);
      Flight::render('orders/form', [
        'titre' => 'Nouvelle commande - SmartTech',
        'clients' => $clients,
        'produits' => $produits,
        'idCustomer' => (string)$idCustomer,
        'lignesSaisies' => $lignesSaisies ?: [['id_product' => '', 'quantite' => '1']],
        'erreurs' => $erreurs,
        'globalError' => '',
        'utilisateur' => $u,
        'flash' => AuthService::recupererFlash()
      ]);
      return;
    }

    try {
      $idOrder = $repo->creerAvecLignes($idCustomer, (int)$u['id'], $lignes);
      AuthService::definirFlash('success', "Commande #$idOrder créée avec succès.");
      Flight::redirect('/commandes/' . $idOrder);
    } catch (Throwable $e) {
      AuthService::definirStatut(500);
      Flight::render('orders/form', [
        'titre' => 'Nouvelle commande - SmartTech',
        'clients' => $clients,
        'produits' => $produits,
        'idCustomer' => (string)$idCustomer,
        'lignesSaisies' => $lignesSaisies,
        'erreurs' => ['id_customer' => '', 'lignes' => ''],
        'globalError' => 'Erreur lors de la création de la commande. Veuillez réessayer.',
        'utilisateur' => $u,
        'flash' => AuthService::recupererFlash()
      ]);
    }
  }

  private static function chargerCommandeEditable($id) {
    if (!AuthService::exigerConnexion()) {
      return null;
    }
    if (AuthService::aRole(['GESTIONNAIRE'])) {
      AuthService::rendreErreur(403, 'Accès refusé (403)', "Un gestionnaire ne peut pas modifier une commande.");
      return null;
    }
    $u = AuthService::utilisateurConnecte();
    $repo = new OrderRepository(Flight::db());
    $commande = $repo->trouverParId((int)$id);

    if (!$commande) {
      AuthService::rendreErreur(404, 'Commande introuvable', "Cette commande n'existe pas.");
      return null;
    }
    $estGestionnaire = AuthService::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR']);
    if (!$estGestionnaire && (int)$commande['id_user'] !== (int)$u['id']) {
      AuthService::rendreErreur(403, 'Accès refusé (403)', "Vous ne pouvez modifier que vos propres commandes.");
      return null;
    }
    if ($commande['statut'] !== 'EN_ATTENTE') {
      AuthService::definirFlash('warning', 'Seule une commande EN_ATTENTE peut être modifiée.');
      Flight::redirect('/commandes/' . (int)$id);
      return null;
    }
    return $commande;
  }

  public static function ajouterLigne($id) {
    if (!self::chargerCommandeEditable($id)) return;

    $req = Flight::request();
    $idProduct = (int)($req->data->id_product ?? 0);
    $quantite = (int)($req->data->quantite ?? 0);

    if ($idProduct <= 0 || $quantite < 1) {
      AuthService::definirFlash('danger', 'Choisissez un produit valide et une quantité d\'au moins 1.');
      Flight::redirect('/commandes/' . (int)$id);
      return;
    }

    $repo = new OrderRepository(Flight::db());
    if ($repo->ajouterLigne((int)$id, $idProduct, $quantite)) {
      AuthService::definirFlash('success', 'Ligne ajoutée et total recalculé.');
    } else {
      AuthService::definirFlash('danger', 'Produit introuvable.');
    }
    Flight::redirect('/commandes/' . (int)$id);
  }

  public static function modifierLigne($id, $idLigne) {
    if (!self::chargerCommandeEditable($id)) return;

    $quantite = (int)(Flight::request()->data->quantite ?? 0);
    if ($quantite < 1) {
      AuthService::definirFlash('danger', 'La quantité doit être au moins 1.');
      Flight::redirect('/commandes/' . (int)$id);
      return;
    }

    $repo = new OrderRepository(Flight::db());
    $repo->modifierQuantiteLigne((int)$id, (int)$idLigne, $quantite);
    AuthService::definirFlash('success', 'Quantité modifiée et total recalculé.');
    Flight::redirect('/commandes/' . (int)$id);
  }

  public static function supprimerLigne($id, $idLigne) {
    if (!self::chargerCommandeEditable($id)) return;

    $repo = new OrderRepository(Flight::db());
    if (count($repo->listerLignes((int)$id)) <= 1) {
      AuthService::definirFlash('warning', 'Une commande doit garder au moins une ligne.');
      Flight::redirect('/commandes/' . (int)$id);
      return;
    }

    $repo->supprimerLigne((int)$id, (int)$idLigne);
    AuthService::definirFlash('success', 'Ligne supprimée et total recalculé.');
    Flight::redirect('/commandes/' . (int)$id);
  }

  public static function changerStatut($id) {
    if (!AuthService::exigerConnexion()) {
      return;
    }

    $nouveauStatut = (string)(Flight::request()->data->statut ?? '');
    $u = AuthService::utilisateurConnecte();
    $repo = new OrderRepository(Flight::db());
    $commande = $repo->trouverParId((int)$id);

    if (!$commande) {
      AuthService::rendreErreur(404, 'Commande introuvable', "Cette commande n'existe pas.");
      return;
    }

    if ($nouveauStatut === 'ANNULEE') {
      if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut annuler une commande.")) {
        return;
      }
    } else {
      if (AuthService::aRole(['GESTIONNAIRE'])) {
        AuthService::rendreErreur(403, 'Accès refusé (403)', "Un gestionnaire peut uniquement annuler une commande.");
        return;
      }
      $estAdmin = AuthService::aRole(['ADMINISTRATEUR']);
      if (!$estAdmin && (int)$commande['id_user'] !== (int)$u['id']) {
        AuthService::rendreErreur(403, 'Accès refusé (403)', "Vous ne pouvez modifier que vos propres commandes.");
        return;
      }
    }

    $transitions = [
      'EN_ATTENTE' => ['VALIDEE', 'ANNULEE'],
      'VALIDEE'    => ['LIVREE', 'ANNULEE'],
      'LIVREE'     => [],
      'ANNULEE'    => [],
    ];
    $statutActuel = $commande['statut'];
    if (!in_array($nouveauStatut, $transitions[$statutActuel] ?? [], true)) {
      AuthService::definirFlash('danger', "Changement de statut impossible ($statutActuel → $nouveauStatut).");
      Flight::redirect('/commandes/' . (int)$id);
      return;
    }

    $repo->changerStatut((int)$id, $nouveauStatut);
    AuthService::definirFlash('success', "Statut mis à jour : $nouveauStatut.");
    Flight::redirect('/commandes/' . (int)$id);
  }

  public static function supprimer($id) {
    if (!AuthService::exigerConnexion()) {
      return;
    }
    if (AuthService::aRole(['GESTIONNAIRE'])) {
      AuthService::rendreErreur(403, 'Accès refusé (403)', "Un gestionnaire peut uniquement annuler une commande.");
      return;
    }

    $u = AuthService::utilisateurConnecte();
    $repo = new OrderRepository(Flight::db());
    $commande = $repo->trouverParId((int)$id);

    if (!$commande) {
      AuthService::rendreErreur(404, 'Commande introuvable', "Cette commande n'existe pas.");
      return;
    }

    if (!AuthService::estAdmin() && (int)$commande['id_user'] !== (int)$u['id']) {
      AuthService::rendreErreur(403, 'Accès refusé (403)', "Vous ne pouvez supprimer que vos propres commandes.");
      return;
    }

    $repo->supprimer((int)$id);
    AuthService::definirFlash('success', "Commande #" . (int)$id . " déplacée dans la corbeille (suppression logique).");
    Flight::redirect('/commandes');
  }

  public static function supprimerDefinitivement($id) {
    if (!AuthService::exigerRole(['ADMINISTRATEUR'], "Accès refusé : la suppression définitive est réservée à l'administrateur.")) {
      return;
    }

    $repo = new OrderRepository(Flight::db());
    $commande = $repo->trouverParId((int)$id, true);
    $retourCorbeille = (Flight::request()->data->from === 'corbeille');

    if (!$commande) {
      AuthService::rendreErreur(404, 'Commande introuvable', "Cette commande n'existe pas.");
      return;
    }

    try {
      $repo->supprimerDefinitivement((int)$id);
      AuthService::definirFlash('success', "Commande #" . (int)$id . " et ses lignes supprimées définitivement.");
      Flight::redirect($retourCorbeille ? '/corbeille' : '/commandes');
    } catch (Throwable $e) {
      AuthService::definirFlash('danger', 'Impossible de supprimer définitivement cette commande.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/commandes/' . (int)$id);
    }
  }
}
