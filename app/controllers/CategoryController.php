<?php
class CategoryController {

  public static function lister() {
    if (!AuthService::exigerConsultation()) {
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

  public static function supprimer($id) {
    if (!AuthService::exigerRole(['GESTIONNAIRE', 'ADMINISTRATEUR'], "Accès refusé : seul un gestionnaire ou un administrateur peut supprimer une catégorie.")) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $categorie = $catRepo->trouverParId((int)$id);
    if (!$categorie) {
      AuthService::rendreErreur(404, 'Catégorie introuvable', "La catégorie demandée n'existe pas.");
      return;
    }

    $nbActifs = $catRepo->compterProduitsActifs((int)$id);
    if ($nbActifs > 0) {
      AuthService::definirFlash('danger', "Impossible de supprimer cette catégorie : {$nbActifs} produit(s) actif(s) y sont rattachés.");
      Flight::redirect('/categories');
      return;
    }

    $catRepo->supprimer((int)$id);
    AuthService::definirFlash('success', 'Catégorie déplacée dans la corbeille (suppression logique).');
    Flight::redirect('/categories');
  }

  public static function supprimerDefinitivement($id) {
    if (!AuthService::exigerRole(['ADMINISTRATEUR'], "Accès refusé : la suppression définitive est réservée à l'administrateur.")) {
      return;
    }

    $catRepo = new CategoryRepository(Flight::db());
    $categorie = $catRepo->trouverParId((int)$id, true);
    $retourCorbeille = (Flight::request()->data->from === 'corbeille');

    if (!$categorie) {
      AuthService::rendreErreur(404, 'Catégorie introuvable', "La catégorie demandée n'existe pas.");
      return;
    }

    $nbTous = $catRepo->compterTousProduits((int)$id);
    if ($nbTous > 0) {
      AuthService::definirFlash('danger', "Suppression définitive bloquée : {$nbTous} produit(s) référencent encore cette catégorie.");
      Flight::redirect($retourCorbeille ? '/corbeille' : '/categories');
      return;
    }

    try {
      $catRepo->supprimerDefinitivement((int)$id);
      AuthService::definirFlash('success', 'Catégorie supprimée définitivement.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/categories');
    } catch (Throwable $e) {
      AuthService::definirFlash('danger', 'Impossible de supprimer définitivement cette catégorie.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/categories');
    }
  }
}
