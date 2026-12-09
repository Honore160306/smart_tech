<?php
class CategoryController {

  public static function lister() {
    if (!AuthService::exigerConnexion()) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $page = Paginator::lirePage(Flight::request()->query->page ?? null);
    $resultat = $catRepo->listerPagine($page, 5);

    Flight::render('categories/index', [
      'titre' => 'Catégories - SmartTech',
      'categories' => $resultat['items'],
      'pagination' => $resultat,
      'peutEditer' => AuthService::peutGererProduits(),
      'values' => ['nom' => ''],
      'errors' => ['nom' => ''],
      'flash' => AuthService::recupererFlash(),
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function traiterCreation() {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut créer une catégorie.")) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $req = Flight::request();
    $res = Validator::validerCategorie(['nom' => $req->data->nom], $catRepo);

    if ($res['ok']) {
      try {
        $catRepo->creer($res['values']['nom']);
        AuthService::definirFlash('success', 'Catégorie créée avec succès.');
        Flight::redirect('/categories');
        return;
      } catch (Throwable $e) {
        AuthService::definirStatut(500);
        AuthService::definirFlash('danger', 'Erreur lors de la création de la catégorie.');
        Flight::redirect('/categories');
        return;
      }
    }

    AuthService::definirStatut(422);
    $resultat = $catRepo->listerPagine(1, 5);
    Flight::render('categories/index', [
      'titre' => 'Catégories - SmartTech',
      'categories' => $resultat['items'],
      'pagination' => $resultat,
      'peutEditer' => true,
      'values' => $res['values'],
      'errors' => $res['errors'],
      'flash' => [],
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function afficherModification($id) {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut modifier une catégorie.")) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $categorie = $catRepo->trouverParId((int)$id);

    if (!$categorie) {
      AuthService::rendreErreur(404, 'Catégorie introuvable', "La catégorie demandée n'existe pas.");
      return;
    }

    Flight::render('categories/edit', [
      'titre' => 'Modifier catégorie - SmartTech',
      'categorie' => $categorie,
      'values' => ['nom' => (string)$categorie['nom']],
      'errors' => ['nom' => ''],
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }

  public static function traiterModification($id) {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire peut modifier une catégorie.")) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $categorie = $catRepo->trouverParId((int)$id);

    if (!$categorie) {
      AuthService::rendreErreur(404, 'Catégorie introuvable', "La catégorie demandée n'existe pas.");
      return;
    }

    $req = Flight::request();
    $res = Validator::validerCategorie(['nom' => $req->data->nom], $catRepo, (int)$id);

    if ($res['ok']) {
      try {
        $catRepo->modifier((int)$id, $res['values']['nom']);
        AuthService::definirFlash('success', 'Catégorie modifiée avec succès.');
        Flight::redirect('/categories');
        return;
      } catch (Throwable $e) {
        AuthService::definirStatut(500);
      }
    } else {
      AuthService::definirStatut(422);
    }

    Flight::render('categories/edit', [
      'titre' => 'Modifier catégorie - SmartTech',
      'categorie' => $categorie,
      'values' => $res['values'],
      'errors' => $res['errors'],
      'utilisateur' => AuthService::utilisateurConnecte()
    ]);
  }
}
