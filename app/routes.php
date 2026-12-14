<?php
require_once __DIR__ . '/controllers/AuthController.php';
require_once __DIR__ . '/controllers/ProfileController.php';
require_once __DIR__ . '/controllers/ProductController.php';
require_once __DIR__ . '/controllers/CategoryController.php';
require_once __DIR__ . '/controllers/OrderController.php';
require_once __DIR__ . '/controllers/CustomerController.php';
require_once __DIR__ . '/controllers/TrashController.php';
require_once __DIR__ . '/services/AuthService.php';
require_once __DIR__ . '/services/Paginator.php';
require_once __DIR__ . '/services/Validator.php';
require_once __DIR__ . '/services/UserService.php';
require_once __DIR__ . '/repositories/UserRepository.php';
require_once __DIR__ . '/repositories/CategoryRepository.php';
require_once __DIR__ . '/repositories/ProductRepository.php';
require_once __DIR__ . '/repositories/OrderRepository.php';
require_once __DIR__ . '/repositories/CustomerRepository.php';

Flight::route('GET /', function () {
  $pdo = Flight::db();
  $categories = (new CategoryRepository($pdo))->listerToutes();
  $produits = (new ProductRepository($pdo))->listerPagine([
    'tri' => 'id',
    'ordre' => 'desc',
  ], 1, 6);

  Flight::render('home/storefront', [
    'titre' => 'SmartTech — Matériel informatique haute performance',
    'utilisateur' => AuthService::utilisateurConnecte(),
    'categoriesAccueil' => $categories,
    'trendingProducts' => $produits['items'],
    'flash' => AuthService::recupererFlash(),
  ]);
});

Flight::route('GET /connexion', ['AuthController', 'afficherConnexion']);
Flight::route('POST /connexion', ['AuthController', 'traiterConnexion']);
Flight::route('POST /visiteur', ['AuthController', 'continuerCommeVisiteur']);
Flight::route('POST /deconnexion', ['AuthController', 'deconnecter']);

Flight::route('GET /profil', ['ProfileController', 'afficher']);
Flight::route('POST /profil', ['ProfileController', 'modifier']);
Flight::route('POST /profil/mot-de-passe', ['ProfileController', 'changerMotDePasse']);

Flight::route('GET /inscription', ['AuthController', 'afficherInscription']);
Flight::route('POST /inscription/acces', ['AuthController', 'verifierAccesInscription']);
Flight::route('POST /inscription', ['AuthController', 'traiterInscription']);
Flight::route('POST /api/valider/inscription', ['AuthController', 'validerInscriptionAjax']);

Flight::route('GET /accueil', function () {
  if (!AuthService::exigerConnexion()) {
    return;
  }

  $u = AuthService::utilisateurConnecte();
  $periode = trim((string)(Flight::request()->query->periode ?? '7j'));
  if (!in_array($periode, ['jour', '7j', 'mois'], true)) {
    $periode = '7j';
  }

  $aujourdhui = date('Y-m-d');
  $fin = date('Y-m-d', strtotime('+1 day'));
  if ($periode === 'jour') {
    $debut = $aujourdhui;
  } elseif ($periode === 'mois') {
    $debut = date('Y-m-01');
  } else {
    $debut = date('Y-m-d', strtotime('-6 days'));
  }

  $idUser = AuthService::aRole(['GESTIONNAIRE', 'ADMINISTRATEUR'])
    ? null
    : (int)$u['id'];

  $pdo = Flight::db();
  $repo = new OrderRepository($pdo);
  $stats = $repo->tableauDeBord($idUser, $debut, $fin, $aujourdhui);
  $evolutionDb = $repo->evolutionTableauDeBord($idUser, $debut, $fin);
  $produitsAccueil = (new ProductRepository($pdo))->listerPagine([
    'tri' => 'id',
    'ordre' => 'desc',
  ], 1, 5);
  $categoriesAccueil = (new CategoryRepository($pdo))->listerToutes();

  $valeursParJour = [];
  foreach ($evolutionDb as $ligne) {
    $valeursParJour[$ligne['jour']] = (float)$ligne['ca'];
  }

  $evolution = [];
  $jour = strtotime($debut);
  $dernierJour = strtotime('-1 day', strtotime($fin));
  while ($jour <= $dernierJour) {
    $date = date('Y-m-d', $jour);
    $evolution[] = [
      'jour' => $date,
      'ca' => $valeursParJour[$date] ?? 0
    ];
    $jour = strtotime('+1 day', $jour);
  }

  Flight::render('home/index', [
    'titre' => 'Accueil - SmartTech',
    'utilisateur' => $u,
    'peutEditer' => AuthService::peutGererProduits(),
    'peutCreerCommande' => !AuthService::aRole(['GESTIONNAIRE']),
    'peutGererClients' => AuthService::peutGererClients(),
    'periode' => $periode,
    'stats' => $stats,
    'evolution' => $evolution,
    'produitsAccueil' => $produitsAccueil['items'],
    'categoriesAccueil' => $categoriesAccueil,
    'flash' => AuthService::recupererFlash()
  ]);
});

// Produits (lecture : utilisateur connecté ; écriture : gestionnaire / administrateur)
Flight::route('GET /produits', ['ProductController', 'lister']);
Flight::route('GET /produits/nouveau', ['ProductController', 'afficherCreation']);
Flight::route('POST /produits/nouveau', ['ProductController', 'traiterCreation']);
Flight::route('GET /produits/@id:[0-9]+', ['ProductController', 'afficherDetail']);
Flight::route('GET /produits/@id:[0-9]+/modifier', ['ProductController', 'afficherModification']);
Flight::route('POST /produits/@id:[0-9]+/modifier', ['ProductController', 'traiterModification']);
Flight::route('POST /produits/@id:[0-9]+/supprimer', ['ProductController', 'supprimer']);
Flight::route('POST /produits/@id:[0-9]+/supprimer-definitivement', ['ProductController', 'supprimerDefinitivement']);

// Catégories
Flight::route('GET /categories', ['CategoryController', 'lister']);
Flight::route('POST /categories/nouveau', ['CategoryController', 'traiterCreation']);
Flight::route('GET /categories/@id:[0-9]+/modifier', ['CategoryController', 'afficherModification']);
Flight::route('POST /categories/@id:[0-9]+/modifier', ['CategoryController', 'traiterModification']);
Flight::route('POST /categories/@id:[0-9]+/supprimer', ['CategoryController', 'supprimer']);
Flight::route('POST /categories/@id:[0-9]+/supprimer-definitivement', ['CategoryController', 'supprimerDefinitivement']);

// Commandes
Flight::route('GET /commandes', ['OrderController', 'lister']);
Flight::route('GET /commandes/nouvelle', ['OrderController', 'afficherCreation']);
Flight::route('POST /commandes/nouvelle', ['OrderController', 'traiterCreation']);
Flight::route('GET /commandes/@id:[0-9]+', ['OrderController', 'afficherDetail']);
Flight::route('POST /commandes/@id:[0-9]+/lignes/ajouter', ['OrderController', 'ajouterLigne']);
Flight::route('POST /commandes/@id:[0-9]+/lignes/@idLigne:[0-9]+/modifier', ['OrderController', 'modifierLigne']);
Flight::route('POST /commandes/@id:[0-9]+/lignes/@idLigne:[0-9]+/supprimer', ['OrderController', 'supprimerLigne']);
Flight::route('POST /commandes/@id:[0-9]+/statut', ['OrderController', 'changerStatut']);
Flight::route('POST /commandes/@id:[0-9]+/supprimer', ['OrderController', 'supprimer']);
Flight::route('POST /commandes/@id:[0-9]+/supprimer-definitivement', ['OrderController', 'supprimerDefinitivement']);

// Clients (CRUD : utilisateur et administrateur uniquement)
Flight::route('GET /clients', ['CustomerController', 'lister']);
Flight::route('GET /clients/nouveau', ['CustomerController', 'afficherCreation']);
Flight::route('POST /clients/nouveau', ['CustomerController', 'traiterCreation']);
Flight::route('GET /clients/@id:[0-9]+', ['CustomerController', 'afficherDetail']);
Flight::route('GET /clients/@id:[0-9]+/modifier', ['CustomerController', 'afficherModification']);
Flight::route('POST /clients/@id:[0-9]+/modifier', ['CustomerController', 'traiterModification']);
Flight::route('POST /clients/@id:[0-9]+/supprimer', ['CustomerController', 'supprimer']);
Flight::route('POST /clients/@id:[0-9]+/supprimer-definitivement', ['CustomerController', 'supprimerDefinitivement']);

// Corbeille (administrateur uniquement)
Flight::route('GET /corbeille', ['TrashController', 'index']);
Flight::route('POST /corbeille/@entite:[a-z]+/@id:[0-9]+/restaurer', ['TrashController', 'restaurer']);
