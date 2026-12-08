<?php
class OrderController {

  public static function lister() {
    if (!AuthService::exigerConnexion()) {
      return;
    }

    $u = AuthService::utilisateurConnecte();
    $estGestionnaire = AuthService::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR']);
    $repo = new OrderRepository(Flight::db());

    $commandes = $repo->lister($estGestionnaire ? null : (int)$u['id']);

    Flight::render('orders/index', [
      'titre' => 'Commandes - SmartTech',
      'commandes' => $commandes,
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
    $peutModifier = ($commande['statut'] === 'EN_ATTENTE') && ($estGestionnaire || $estProprietaire);
    $peutChangerStatut = ($estGestionnaire || $estProprietaire);

    Flight::render('orders/show', [
      'titre' => 'Commande #' . (int)$commande['id'] . ' - SmartTech',
      'commande' => $commande,
      'lignes' => $repo->listerLignes((int)$id),
      'produits' => $peutModifier ? $repo->listerProduits() : [],
      'peutModifier' => $peutModifier,
      'peutChangerStatut' => $peutChangerStatut,
      'peutAnnuler' => $estGestionnaire,
      'utilisateur' => $u,
      'flash' => AuthService::recupererFlash()
    ]);
  }

  public static function afficherCreation() {
    if (!AuthService::exigerConnexion()) {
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
      'erreur' => '',
      'utilisateur' => AuthService::utilisateurConnecte(),
      'flash' => AuthService::recupererFlash()
    ]);
  }

  public static function traiterCreation() {
    if (!AuthService::exigerConnexion()) {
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

    $idsProduitsValides = array_column($produits, 'id');
    $lignes = [];
    $lignesSaisies = [];
    $erreur = $clientValide ? '' : 'Veuillez choisir un client valide.';

    foreach ($idsProduits as $i => $pidRaw) {
      $pid = (int)$pidRaw;
      $qte = (int)($quantites[$i] ?? 0);
      $lignesSaisies[] = ['id_product' => (string)$pidRaw, 'quantite' => $qte > 0 ? $qte : 1];

      if ($pid === 0) {
        continue; 
      }
      if (!in_array($pid, array_map('intval', $idsProduitsValides), true) || $qte < 1) {
        $erreur = 'Chaque produit choisi doit être valide avec une quantité d\'au moins 1.';
        break;
      }
      $lignes[] = ['id_product' => $pid, 'quantite' => $qte];
    }

    if ($erreur === '' && empty($lignes)) {
      $erreur = 'Veuillez ajouter au moins un produit à la commande.';
    }

    if ($erreur !== '') {
      Flight::render('orders/form', [
        'titre' => 'Nouvelle commande - SmartTech',
        'clients' => $clients,
        'produits' => $produits,
        'idCustomer' => (string)$idCustomer,
        'lignesSaisies' => $lignesSaisies ?: [['id_product' => '', 'quantite' => 1]],
        'erreur' => $erreur,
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
      Flight::render('orders/form', [
        'titre' => 'Nouvelle commande - SmartTech',
        'clients' => $clients,
        'produits' => $produits,
        'idCustomer' => (string)$idCustomer,
        'lignesSaisies' => $lignesSaisies,
        'erreur' => 'Erreur lors de la création de la commande. Veuillez réessayer.',
        'utilisateur' => $u,
        'flash' => AuthService::recupererFlash()
      ]);
    }
  }

  private static function chargerCommandeEditable($id) {
    if (!AuthService::exigerConnexion()) {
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
      $estGestionnaire = AuthService::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR']);
      if (!$estGestionnaire && (int)$commande['id_user'] !== (int)$u['id']) {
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
}
