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
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand fw-bold" href="/accueil">SmartTech</a>
    <div class="navbar-nav me-auto">
      <a class="nav-link <?= ($uriActuelle === '/accueil') ? 'active' : '' ?>" href="/accueil">Accueil</a>
      <?php if (class_exists('AuthService') && AuthService::peutGererClients()): ?>
        <a class="nav-link <?= (strpos($uriActuelle, '/clients') === 0) ? 'active' : '' ?>" href="/clients">Clients</a>
      <?php endif; ?>
      <a class="nav-link <?= (strpos($uriActuelle, '/produits') === 0) ? 'active' : '' ?>" href="/produits">Produits</a>
      <a class="nav-link <?= (strpos($uriActuelle, '/categories') === 0) ? 'active' : '' ?>" href="/categories">Catégories</a>
      <a class="nav-link <?= (strpos($uriActuelle, '/commandes') === 0) ? 'active' : '' ?>" href="/commandes">Commandes</a>
      <?php if (class_exists('AuthService') && AuthService::estAdmin()): ?>
        <a class="nav-link <?= (strpos($uriActuelle, '/corbeille') === 0) ? 'active' : '' ?>" href="/corbeille">Corbeille</a>
      <?php endif; ?>
    </div>
    <?php if ($uHeader): ?>
      <div class="d-flex align-items-center gap-3 text-light">
        <span class="small">
          <?= echapper(($uHeader['prenom'] ?? '') . ' ' . ($uHeader['nom'] ?? '')) ?>
          <span class="badge bg-secondary ms-1"><?= echapper($uHeader['role'] ?? '') ?></span>
        </span>
        <a class="btn btn-outline-light btn-sm" href="/profil">Profil</a>
        <form method="post" action="/deconnexion" class="m-0">
          <button type="submit" class="btn btn-outline-light btn-sm">Déconnexion</button>
        </form>
      </div>
    <?php endif; ?>
  </div>
</nav>

<main class="container py-4">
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
