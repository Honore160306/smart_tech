<?php
if (!function_exists('echapper')) {
  function echapper($valeur) {
    return htmlspecialchars((string)($valeur ?? ''), ENT_QUOTES, 'UTF-8');
  }
}
if (!function_exists('classeInvalide')) {
  function classeInvalide($erreurs, $champ) {
    return (($erreurs[$champ] ?? '') !== '') ? 'is-invalid' : '';
  }
}
if (!function_exists('formaterPrix')) {
  function formaterPrix($prix) {
    $num = (float)$prix;
    $decimales = (floor($num) == $num) ? 0 : 2;
    return number_format($num, $decimales, ',', ' ') . ' Ar';
  }
}
if (!function_exists('construireUrlListe')) {
  function construireUrlListe($baseUrl, array $params = []) {
    $filtresPropres = [];
    foreach ($params as $cle => $val) {
      if ($val !== null && $val !== '') {
        $filtresPropres[$cle] = (string)$val;
      }
    }
    if (empty($filtresPropres)) {
      return $baseUrl;
    }
    return $baseUrl . '?' . http_build_query($filtresPropres);
  }
}
if (!function_exists('lienTri')) {
  function lienTri($baseUrl, $colonne, $libelle, $triActuel, $ordreActuel, array $filtres = []) {
    $estActif = ($triActuel === $colonne);
    if ($estActif) {
      $prochainOrdre = ($ordreActuel === 'asc') ? 'desc' : 'asc';
      $indicateur = ($ordreActuel === 'asc') ? '▲' : '▼';
    } else {
      $prochainOrdre = in_array($colonne, ['id', 'date', 'prix', 'total', 'stock'], true) ? 'desc' : 'asc';
      $indicateur = '↕';
    }
    $url = construireUrlListe($baseUrl, array_merge($filtres, [
      'tri' => $colonne,
      'ordre' => $prochainOrdre,
    ]));
    $classeIndicateur = $estActif ? 'text-primary' : 'text-muted opacity-50';
    return '<a href="' . echapper($url) . '" class="text-decoration-none text-dark d-inline-flex align-items-center gap-1">'
      . '<span>' . echapper($libelle) . '</span>'
      . '<span class="small ' . $classeIndicateur . '">' . $indicateur . '</span>'
      . '</a>';
  }
}
$uriActuelle = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$uHeader = $utilisateur ?? ($_SESSION['utilisateur'] ?? null);
$rechercheHeader = (string)($_GET['q'] ?? '');
$pageCss = 'storefront';
if ($uriActuelle !== '/') {
  if (strpos($uriActuelle, '/accueil') === 0) $pageCss = 'dashboard';
  elseif (strpos($uriActuelle, '/produits') === 0) $pageCss = 'products';
  elseif (strpos($uriActuelle, '/categories') === 0) $pageCss = 'categories';
  elseif (strpos($uriActuelle, '/commandes') === 0) $pageCss = 'orders';
  elseif (strpos($uriActuelle, '/clients') === 0) $pageCss = 'clients';
  elseif (strpos($uriActuelle, '/profil') === 0) $pageCss = 'profile';
  elseif (strpos($uriActuelle, '/connexion') === 0 || strpos($uriActuelle, '/inscription') === 0) $pageCss = 'auth';
  elseif (strpos($uriActuelle, '/corbeille') === 0) $pageCss = 'trash';
  else $pageCss = 'errors';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= echapper($titre ?? 'SmartTech') ?></title>
  <meta name="theme-color" content="#c81e1e">
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/dashboard.css">
  <link rel="stylesheet" href="/css/style.css">
  <link rel="stylesheet" href="/css/pages/<?= echapper($pageCss) ?>.css">
</head>
<body>
<div class="smart-promo">
  <span class="smart-promo-mark" aria-hidden="true">◆</span>
  Livraison suivie sur tout Madagascar <span aria-hidden="true">·</span> Des composants choisis pour durer
</div>
<header class="smart-header">
  <div class="smart-header-main">
     <button class="smart-menu-toggle" type="button" aria-controls="smart-sidebar" aria-expanded="false">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 6h16M4 12h16M4 18h16" /></svg>
    </button>
    <a class="smart-brand" href="/" aria-label="SmartTech, accueil">
      <span class="smart-brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" focusable="false"><path d="M16 2 29 9.5v13L16 30 3 22.5v-13L16 2Z" /><path d="m10 11 6-3.5 6 3.5v10l-6 3.5-6-3.5V11Z" /><path d="M13 16h6M16 13v6" /></svg>
      </span>
      <span class="smart-brand-copy"><strong>Smart<span>Tech</span></strong><small>Configure. Équipe. Performe.</small></span>
    </a>
    <form class="smart-search" method="get" action="/produits" role="search">
      <label class="visually-hidden" for="recherche-globale">Rechercher dans les produits</label>
      <input id="recherche-globale" type="search" name="q" placeholder="Rechercher un PC, composant, écran..." value="<?= echapper($rechercheHeader) ?>">
      <button type="submit" aria-label="Rechercher">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.4" /><path d="m16 16 4.2 4.2" /></svg>
      </button>
    </form>
    <div class="smart-account">
      <?php if ($uHeader && !AuthService::estVisiteur()): ?>
        <a href="/profil" class="smart-account-link">
          <span class="smart-avatar" aria-hidden="true"><?= echapper(strtoupper(substr((string)($uHeader['prenom'] ?? 'S'), 0, 1))) ?></span>
          <span><small>Bonjour, <?= echapper($uHeader['prenom'] ?? '') ?></small><strong>Mon compte</strong></span>
        </a>
        <a href="/commandes" class="smart-cart-link" aria-label="Mes commandes">
          <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 4h2l2.2 11.2a2 2 0 0 0 2 1.6h8.9a2 2 0 0 0 2-1.6L22 8H6" /><circle cx="10" cy="21" r="1" /><circle cx="18" cy="21" r="1" /></svg>
          <span>Commandes</span>
        </a>
        <form method="post" action="/deconnexion" class="m-0">
          <button type="submit" class="smart-logout">Déconnexion</button>
        </form>
      <?php else: ?>
        <a href="/connexion" class="smart-account-link">
          <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="4" /><path d="M4.5 21a7.5 7.5 0 0 1 15 0" /></svg>
          <span><small>Espace client</small><strong>Se connecter</strong></span>
        </a>
      <?php endif; ?>
    </div>
  </div>
</header>
<button class="smart-sidebar-backdrop" type="button" aria-label="Fermer le menu" tabindex="-1"></button>
<aside class="smart-sidebar" id="smart-sidebar" aria-label="Menu principal" aria-hidden="true" inert>
  <div class="smart-sidebar-heading">
    <span>Explorer SmartTech</span>
    <button class="smart-sidebar-close" type="button" aria-label="Fermer le menu">
      <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18" /></svg>
    </button>
  </div>
  <nav class="smart-sidebar-nav" aria-label="Navigation principale">
    <span class="smart-sidebar-label">Navigation</span>
    <a class="smart-sidebar-link <?= ($uriActuelle === '/') ? 'active' : '' ?>" href="/">Accueil</a>
    <a class="smart-sidebar-link" href="/#produits">Nouveautés</a>
    <a class="smart-sidebar-link" href="/#setups">Configurations</a>
    <a class="smart-sidebar-link <?= (strpos($uriActuelle, '/produits') === 0) ? 'active' : '' ?>" href="/produits">Boutique</a>
    <a class="smart-sidebar-link <?= (strpos($uriActuelle, '/categories') === 0) ? 'active' : '' ?>" href="/categories">Catégories</a>
    <?php if ($uHeader && !AuthService::estVisiteur()): ?>
      <a class="smart-sidebar-link <?= (strpos($uriActuelle, '/accueil') === 0) ? 'active' : '' ?>" href="/accueil">Tableau de bord</a>
      <a class="smart-sidebar-link <?= (strpos($uriActuelle, '/commandes') === 0) ? 'active' : '' ?>" href="/commandes">Commandes</a>
    <?php endif; ?>
    <?php if (class_exists('AuthService') && AuthService::peutGererClients()): ?>
      <a class="smart-sidebar-link <?= (strpos($uriActuelle, '/clients') === 0) ? 'active' : '' ?>" href="/clients">Clients</a>
    <?php endif; ?>
    <?php if (class_exists('AuthService') && AuthService::estAdmin()): ?>
      <a class="smart-sidebar-link <?= (strpos($uriActuelle, '/corbeille') === 0) ? 'active' : '' ?>" href="/corbeille">Corbeille</a>
    <?php endif; ?>
  </nav>
  <nav class="smart-sidebar-nav smart-sidebar-categories" aria-label="Catégories rapides">
    <span class="smart-sidebar-label">Catégories</span>
    <a class="smart-sidebar-link" href="/produits?q=ordinateur"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="13" rx="1.5" /><path d="M8 21h8M12 17v4" /></svg><span>PC &amp; Workstations</span></a>
    <a class="smart-sidebar-link" href="/produits?q=processeur"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="7" width="10" height="10" rx="1" /><path d="M9 1v4m6-4v4M9 19v4m6-4v4M1 9h4m-4 6h4m14-6h4m-4 6h4" /></svg><span>Composants</span></a>
    <a class="smart-sidebar-link" href="/categories"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="4" width="18" height="14" rx="1.5" /><path d="M8 22h8m-4-4v4" /></svg><span>Écrans</span></a>
    <a class="smart-sidebar-link" href="/produits?q=clavier"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="6" width="20" height="12" rx="2" /><path d="M6 10h.01M9 10h.01M12 10h.01M15 10h.01M18 10h.01M7 14h10" /></svg><span>Périphériques</span></a>
    <a class="smart-sidebar-link" href="/produits?q=stockage"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="3" width="16" height="18" rx="2" /><path d="M8 7h8m-8 4h8m-8 4h5m5 3h.01" /></svg><span>Stockage &amp; Réseau</span></a>
    <a class="smart-sidebar-link smart-sidebar-sale" href="/produits?tri=prix&amp;ordre=asc"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="m12 3 2.8 5.7L21 9.6l-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9L12 3Z" /></svg><span>Offres</span></a>
  </nav>
</aside>

<main class="container smart-main py-4">
  <?php if (!empty($flash) && is_array($flash)): ?>
    <?php
      $iconesFlash = [
        'success' => '✓ Réussi : ',
        'danger' => '✕ Erreur : ',
        'warning' => '⚠ Attention : ',
        'info' => 'ℹ Information : '
      ];
    ?>
    <?php foreach ($flash as $type => $msg): ?>
      <div class="alert alert-<?= echapper($type) ?>" role="alert">
        <?= echapper($iconesFlash[$type] ?? 'Information : ') ?>
        <?= echapper($msg) ?>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
