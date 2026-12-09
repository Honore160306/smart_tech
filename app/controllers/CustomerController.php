<?php
class CustomerController {

  private static function exigerDroitClient() {
    return AuthService::exigerRole(
      ['UTILISATEUR', 'ADMINISTRATEUR'],
      "Accès refusé : seuls l'utilisateur et l'administrateur peuvent accéder à la gestion des clients."
    );
  }

  private static function lireEntrees() {
    $req = Flight::request();
    return [
      'nom' => $req->data->nom,
      'prenom' => $req->data->prenom,
      'email' => $req->data->email,
      'telephone' => $req->data->telephone,
      'adresse' => $req->data->adresse,
    ];
  }

  public static function lister() {
    if (!self::exigerDroitClient()) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $req = Flight::request();

    $recherche = trim((string)($req->query->q ?? ''));
    $trisAutorises = ['id', 'nom', 'email', 'telephone', 'date'];
    $tri = (string)($req->query->tri ?? 'id');
    if (!in_array($tri, $trisAutorises, true)) {
      $tri = 'id';
    }
    $ordre = (strtolower((string)($req->query->ordre ?? 'desc')) === 'asc') ? 'asc' : 'desc';
    $page = Paginator::lirePage($req->query->page ?? null);

    $criteres = [
      'q' => $recherche,
      'tri' => $tri,
      'ordre' => $ordre,
    ];

    $resultat = $repo->listerPagine($criteres, $page, 5);

    Flight::render('clients/index', [
      'titre' => 'Clients - SmartTech',
      'clients' => $resultat['items'],
      'pagination' => $resultat,
      'filtres' => ['q' => $recherche],
      'tri' => $tri,
      'ordre' => $ordre,
      'filtresActifs' => ($recherche !== ''),
      'flash' => AuthService::recupererFlash(),
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function afficherDetail($id) {
    if (!self::exigerDroitClient()) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $client = $repo->trouverParId((int)$id);

    if (!$client) {
      AuthService::rendreErreur(404, 'Client introuvable', "Le client demandé n'existe pas ou a été supprimé.");
      return;
    }

    Flight::render('clients/show', [
      'titre' => trim(($client['prenom'] ?? '') . ' ' . $client['nom']) . ' - SmartTech',
      'client' => $client,
      'flash' => AuthService::recupererFlash(),
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function afficherCreation() {
    if (!self::exigerDroitClient()) {
      return;
    }

    Flight::render('clients/form', [
      'titre' => 'Nouveau client - SmartTech',
      'mode' => 'creation',
      'clientId' => null,
      'values' => [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'telephone' => '',
        'adresse' => '',
      ],
      'errors' => [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'telephone' => '',
        'adresse' => '',
      ],
      'globalError' => '',
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function traiterCreation() {
    if (!self::exigerDroitClient()) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $entrees = self::lireEntrees();
    $res = Validator::validerClient($entrees);

    if ($res['ok']) {
      try {
        $nouvelId = $repo->creer($res['values']);
        AuthService::definirFlash('success', 'Client créé avec succès.');
        Flight::redirect('/clients/' . $nouvelId);
        return;
      } catch (Throwable $e) {
        AuthService::definirStatut(500);
        Flight::render('clients/form', [
          'titre' => 'Nouveau client - SmartTech',
          'mode' => 'creation',
          'clientId' => null,
          'values' => $res['values'],
          'errors' => $res['errors'],
          'globalError' => "Une erreur est survenue lors de l'enregistrement du client.",
          'utilisateur' => AuthService::utilisateurConnecte(),
        ]);
        return;
      }
    }

    AuthService::definirStatut(422);
    Flight::render('clients/form', [
      'titre' => 'Nouveau client - SmartTech',
      'mode' => 'creation',
      'clientId' => null,
      'values' => $res['values'],
      'errors' => $res['errors'],
      'globalError' => 'Veuillez corriger les erreurs dans le formulaire.',
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function afficherModification($id) {
    if (!self::exigerDroitClient()) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $client = $repo->trouverParId((int)$id);

    if (!$client) {
      AuthService::rendreErreur(404, 'Client introuvable', "Le client demandé n'existe pas.");
      return;
    }

    Flight::render('clients/form', [
      'titre' => 'Modifier ' . $client['nom'] . ' - SmartTech',
      'mode' => 'modification',
      'clientId' => (int)$client['id'],
      'values' => [
        'nom' => (string)$client['nom'],
        'prenom' => (string)($client['prenom'] ?? ''),
        'email' => (string)($client['email'] ?? ''),
        'telephone' => (string)($client['telephone'] ?? ''),
        'adresse' => (string)($client['adresse'] ?? ''),
      ],
      'errors' => [
        'nom' => '',
        'prenom' => '',
        'email' => '',
        'telephone' => '',
        'adresse' => '',
      ],
      'globalError' => '',
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function traiterModification($id) {
    if (!self::exigerDroitClient()) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $client = $repo->trouverParId((int)$id);

    if (!$client) {
      AuthService::rendreErreur(404, 'Client introuvable', "Le client demandé n'existe pas.");
      return;
    }

    $entrees = self::lireEntrees();
    $res = Validator::validerClient($entrees);

    if ($res['ok']) {
      try {
        $repo->modifier((int)$id, $res['values']);
        AuthService::definirFlash('success', 'Client modifié avec succès.');
        Flight::redirect('/clients/' . (int)$id);
        return;
      } catch (Throwable $e) {
        AuthService::definirStatut(500);
        Flight::render('clients/form', [
          'titre' => 'Modifier ' . $client['nom'] . ' - SmartTech',
          'mode' => 'modification',
          'clientId' => (int)$id,
          'values' => $res['values'],
          'errors' => $res['errors'],
          'globalError' => "Une erreur est survenue lors de la modification du client.",
          'utilisateur' => AuthService::utilisateurConnecte(),
        ]);
        return;
      }
    }

    AuthService::definirStatut(422);
    Flight::render('clients/form', [
      'titre' => 'Modifier ' . $client['nom'] . ' - SmartTech',
      'mode' => 'modification',
      'clientId' => (int)$id,
      'values' => $res['values'],
      'errors' => $res['errors'],
      'globalError' => 'Veuillez corriger les erreurs dans le formulaire.',
      'utilisateur' => AuthService::utilisateurConnecte(),
    ]);
  }

  public static function supprimer($id) {
    if (!self::exigerDroitClient()) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $client = $repo->trouverParId((int)$id);

    if (!$client) {
      AuthService::rendreErreur(404, 'Client introuvable', "Le client demandé n'existe pas.");
      return;
    }

    $repo->supprimer((int)$id);
    AuthService::definirFlash('success', 'Client déplacé dans la corbeille (suppression logique).');
    Flight::redirect('/clients');
  }

  public static function supprimerDefinitivement($id) {
    if (!AuthService::exigerRole(['ADMINISTRATEUR'], "Accès refusé : la suppression définitive est réservée à l'administrateur.")) {
      return;
    }

    $repo = new CustomerRepository(Flight::db());
    $client = $repo->trouverParId((int)$id, true);
    $retourCorbeille = (Flight::request()->data->from === 'corbeille');

    if (!$client) {
      AuthService::rendreErreur(404, 'Client introuvable', "Le client demandé n'existe pas.");
      return;
    }

    $nbCommandes = $repo->compterCommandes((int)$id);
    if ($nbCommandes > 0) {
      AuthService::definirFlash('danger', "Suppression définitive bloquée : ce client est encore lié à {$nbCommandes} commande(s).");
      Flight::redirect($retourCorbeille ? '/corbeille' : '/clients/' . (int)$id);
      return;
    }

    try {
      $repo->supprimerDefinitivement((int)$id);
      AuthService::definirFlash('success', 'Client supprimé définitivement.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/clients');
    } catch (Throwable $e) {
      AuthService::definirFlash('danger', 'Impossible de supprimer définitivement ce client.');
      Flight::redirect($retourCorbeille ? '/corbeille' : '/clients/' . (int)$id);
    }
  }
}
