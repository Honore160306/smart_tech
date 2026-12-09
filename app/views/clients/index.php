<?php
$filtres = $filtres ?? ['q' => ''];
$tri = $tri ?? 'id';
$ordre = $ordre ?? 'desc';
$filtresActifs = $filtresActifs ?? false;
$pagination = $pagination ?? ['total' => count($clients), 'page' => 1, 'parPage' => 5, 'totalPages' => 1];
require __DIR__ . '/../partials/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">Clients</li>
  </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Liste des clients</h1>
    <p class="text-muted mb-0">
      <?= (int)$pagination['total'] ?> client(s) au total
      <?php if ($filtresActifs): ?>
        — <a href="/clients">Réinitialiser la recherche</a>
      <?php endif; ?>
    </p>
  </div>
  <a href="/clients/nouveau" class="btn btn-primary">+ Nouveau client</a>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <form method="get" action="/clients" data-filter-form class="row g-2 align-items-end">
      <input type="hidden" name="tri" value="<?= echapper($tri) ?>">
      <input type="hidden" name="ordre" value="<?= echapper($ordre) ?>">

      <div class="col-md-9">
        <label for="recherche-clients" class="form-label small text-muted mb-1">Rechercher un client</label>
        <input id="recherche-clients" name="q" type="search"
               class="form-control"
               placeholder="Nom, prénom, email, téléphone ou adresse..."
               value="<?= echapper($filtres['q'] ?? '') ?>"
               data-debounce-search
               data-debounce-ms="350">
      </div>

      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Rechercher</button>
        <?php if ($filtresActifs || $tri !== 'id' || $ordre !== 'desc'): ?>
          <a href="/clients" class="btn btn-outline-secondary">Réinitialiser</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if (empty($clients)): ?>
  <div class="card shadow-sm">
    <div class="card-body text-center py-5">
      <?php if ($filtresActifs): ?>
        <h2 class="h5 mb-2">Aucun résultat trouvé</h2>
        <p class="text-muted mb-3">Aucun client ne correspond à votre recherche.</p>
        <a href="/clients" class="btn btn-outline-primary">Réinitialiser la recherche</a>
      <?php else: ?>
        <p class="text-muted mb-3">Aucun client enregistré pour le moment.</p>
        <a href="/clients/nouveau" class="btn btn-primary">Ajouter un premier client</a>
      <?php endif; ?>
    </div>
  </div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th><?= lienTri('/clients', 'id', '#', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/clients', 'nom', 'Client', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/clients', 'email', 'E-mail', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/clients', 'telephone', 'Téléphone', $tri, $ordre, $filtres) ?></th>
            <th>Adresse</th>
            <th class="text-center">Commandes</th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($clients as $c): ?>
            <tr>
              <td class="text-muted">#<?= (int)$c['id'] ?></td>
              <td>
                <a href="/clients/<?= (int)$c['id'] ?>" class="fw-semibold text-decoration-none">
                  <?= echapper(trim(($c['prenom'] ?? '') . ' ' . $c['nom'])) ?>
                </a>
              </td>
              <td><?= echapper($c['email'] ?: '—') ?></td>
              <td><?= echapper($c['telephone'] ?: '—') ?></td>
              <td><?= echapper($c['adresse'] ?: '—') ?></td>
              <td class="text-center">
                <span class="badge bg-secondary"><?= (int)($c['nb_commandes'] ?? 0) ?></span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="/clients/<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a>
                  <a href="/clients/<?= (int)$c['id'] ?>/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
                  <form method="post" action="/clients/<?= (int)$c['id'] ?>/supprimer" class="d-inline"
                        onsubmit="return confirm('Confirmer la suppression de ce client ?');">
                    <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php
    $paginationBaseUrl = '/clients';
    $paginationParams = array_merge($filtres, ['tri' => $tri, 'ordre' => $ordre]);
    require __DIR__ . '/../partials/pagination.php';
  ?>
<?php endif; ?>

<script src="/js/liste-filtres.js" defer></script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
