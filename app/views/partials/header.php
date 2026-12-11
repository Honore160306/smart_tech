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
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= echapper($titre ?? 'SmartTech') ?></title>
  <link rel="stylesheet" href="/css/bootstrap.min.css">
  <link rel="stylesheet" href="/css/dashboard.css">
</head>
<body>
<div class="smart-promo">
  <span class="smart-promo-mark" aria-hidden="true">◆</span>
  SmartTech <span>·</span> Le matériel qu'il vous faut, au bon endroit
</div>
<header class="smart-header">
  <div class="smart-header-main">
    <a class="smart-brand" href="<?= AuthService::estVisiteur() ? '/produits' : '/accueil' ?>" aria-label="SmartTech">
      <span class="smart-brand-mark" aria-hidden="true">
        <svg viewBox="0 0 32 32" focusable="false"><path d="M5 8h22v14H5zM11 27h10M16 22v5M9 12h14v7H9z" /></svg>
      </span>
      <span>Smart<span>Tech</span></span>
    </a>
    <form class="smart-search" method="get" action="/produits" role="search">
      <label class="visually-hidden" for="recherche-globale">Rechercher dans les produits</label>
      <span class="smart-search-scope" aria-hidden="true">Tout</span>
      <input id="recherche-globale" type="search" name="q" placeholder="Rechercher un produit, une marque..." value="<?= echapper($rechercheHeader) ?>">
      <button type="submit" aria-label="Rechercher">
        <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.4" /><path d="m16 16 4.2 4.2" /></svg>
      </button>
    </form>
    <?php if ($uHeader): ?>
      <div class="smart-account">
        <?php if (AuthService::estVisiteur()): ?>
          <span class="smart-account-link"><span><small>Mode visiteur</small><strong>Consultation du catalogue</strong></span></span>
          <a href="/connexion" class="smart-logout">Se connecter</a>
        <?php else: ?>
          <a href="/profil" class="smart-account-link">
            <span class="smart-avatar" aria-hidden="true"><?= echapper(strtoupper(substr((string)($uHeader['prenom'] ?? 'S'), 0, 1))) ?></span>
            <span><small>Bonjour, <?= echapper($uHeader['prenom'] ?? '') ?></small><strong>Mon compte</strong></span>
          </a>
          <form method="post" action="/deconnexion" class="m-0">
            <button type="submit" class="smart-logout">Déconnexion</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
  <nav class="smart-nav" aria-label="Navigation principale">
    <div class="smart-nav-inner">
      <?php if (!AuthService::estVisiteur()): ?>
        <a class="smart-nav-link <?= ($uriActuelle === '/accueil') ? 'active' : '' ?>" href="/accueil">Accueil</a>
      <?php endif; ?>
      <a class="smart-nav-link <?= (strpos($uriActuelle, '/produits') === 0) ? 'active' : '' ?>" href="/produits">Produits</a>
      <a class="smart-nav-link <?= (strpos($uriActuelle, '/categories') === 0) ? 'active' : '' ?>" href="/categories">Catégories</a>
      <?php if (!AuthService::estVisiteur()): ?>
        <a class="smart-nav-link <?= (strpos($uriActuelle, '/commandes') === 0) ? 'active' : '' ?>" href="/commandes">Commandes</a>
      <?php endif; ?>
      <?php if (class_exists('AuthService') && AuthService::peutGererClients()): ?>
        <a class="smart-nav-link <?= (strpos($uriActuelle, '/clients') === 0) ? 'active' : '' ?>" href="/clients">Clients</a>
      <?php endif; ?>
      <?php if (class_exists('AuthService') && AuthService::estAdmin()): ?>
        <a class="smart-nav-link <?= (strpos($uriActuelle, '/corbeille') === 0) ? 'active' : '' ?>" href="/corbeille">Corbeille</a>
      <?php endif; ?>
    </div>
  </nav>
</header>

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
