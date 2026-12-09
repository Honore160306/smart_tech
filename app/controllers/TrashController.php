<?php
class TrashController {

  private static function exigerAdmin() {
    return AuthService::exigerRole(
      ['ADMINISTRATEUR'],
      "Accès refusé : la corbeille et la suppression définitive sont réservées à l'administrateur."
    );
  }

  public static function index() {
    if (!self::exigerAdmin()) {
      return;
    }

    $pdo = Flight::db();
    $clientRepo = new CustomerRepository($pdo);
    $prodRepo = new ProductRepository($pdo);
    $catRepo = new CategoryRepository($pdo);
    $orderRepo = new OrderRepository($pdo);

    Flight::render('trash/index', [
      'titre' => 'Corbeille - SmartTech',
      'clients' => $clientRepo->listerSupprimes(),
      'produits' => $prodRepo->listerSupprimes(),
      'categories' => $catRepo->listerSupprimes(),
      'commandes' => $orderRepo->listerSupprimes(),
      'flash' => AuthService::recupererFlash(),
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function restaurer($entite, $id) {
    if (!self::exigerAdmin()) {
      return;
    }

    $pdo = Flight::db();
    $id = (int)$id;

    switch ($entite) {
      case 'client':
        $repo = new CustomerRepository($pdo);
        $item = $repo->trouverParId($id, true);
        if (!$item || $item['deleted_at'] === null) {
          AuthService::rendreErreur(404, 'Élément introuvable', "Ce client n'est pas dans la corbeille.");
          return;
        }
        $repo->restaurer($id);
        AuthService::definirFlash('success', 'Client restauré avec succès.');
        break;

      case 'produit':
        $prodRepo = new ProductRepository($pdo);
        $catRepo = new CategoryRepository($pdo);
        $item = $prodRepo->trouverParId($id, true);
        if (!$item || $item['deleted_at'] === null) {
          AuthService::rendreErreur(404, 'Élément introuvable', "Ce produit n'est pas dans la corbeille.");
          return;
        }
        $cat = $catRepo->trouverParId((int)$item['id_category'], false);
        if (!$cat) {
          AuthService::definirFlash('warning', "Restaurez d'abord la catégorie associée à ce produit.");
          Flight::redirect('/corbeille');
          return;
        }
        $prodRepo->restaurer($id);
        AuthService::definirFlash('success', 'Produit restauré avec succès.');
        break;

      case 'categorie':
        $repo = new CategoryRepository($pdo);
        $item = $repo->trouverParId($id, true);
        if (!$item || $item['deleted_at'] === null) {
          AuthService::rendreErreur(404, 'Élément introuvable', "Cette catégorie n'est pas dans la corbeille.");
          return;
        }
        $repo->restaurer($id);
        AuthService::definirFlash('success', 'Catégorie restaurée avec succès.');
        break;

      case 'commande':
        $orderRepo = new OrderRepository($pdo);
        $clientRepo = new CustomerRepository($pdo);
        $item = $orderRepo->trouverParId($id, true);
        if (!$item || $item['deleted_at'] === null) {
          AuthService::rendreErreur(404, 'Élément introuvable', "Cette commande n'est pas dans la corbeille.");
          return;
        }
        if (!$clientRepo->trouverParId((int)$item['id_customer'], false)) {
          AuthService::definirFlash('warning', "Restaurez d'abord le client associé à cette commande.");
          Flight::redirect('/corbeille');
          return;
        }
        $orderRepo->restaurer($id);
        AuthService::definirFlash('success', 'Commande restaurée avec succès.');
        break;

      default:
        AuthService::rendreErreur(404, 'Type inconnu', "Type d'entité inconnu.");
        return;
    }

    Flight::redirect('/corbeille');
  }
}

