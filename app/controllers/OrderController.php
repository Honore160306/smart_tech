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

    Flight::render('orders/show', [
      'titre' => 'Commande #' . (int)$commande['id'] . ' - SmartTech',
      'commande' => $commande,
      'lignes' => $repo->listerLignes((int)$id),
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
}
