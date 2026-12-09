<?php
$filtres = $filtres ?? ['q' => '', 'statut' => '', 'date_debut' => '', 'date_fin' => ''];
$statutsDisponibles = $statutsDisponibles ?? ['EN_ATTENTE', 'VALIDEE', 'LIVREE', 'ANNULEE'];
$tri = $tri ?? 'id';
$ordre = $ordre ?? 'desc';
$filtresActifs = $filtresActifs ?? false;
$pagination = $pagination ?? ['total' => count($commandes), 'page' => 1, 'parPage' => 5, 'totalPages' => 1];
$badgesStatut = [
  'EN_ATTENTE' => 'bg-warning text-dark',
  'VALIDEE' => 'bg-primary',
  'LIVREE' => 'bg-success',
  'ANNULEE' => 'bg-danger',
];
require __DIR__ . '/../partials/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">Commandes</li>
  </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Liste des commandes</h1>
    <p class="text-muted mb-0">
      <?= (int)$pagination['total'] ?> commande(s) trouvée(s)
      <?php if ($filtresActifs): ?>
        — <a href="/commandes">Réinitialiser les filtres</a>
      <?php endif; ?>
    </p>
  </div>
  <?php if (!empty($peutCreer)): ?>
    <a href="/commandes/nouvelle" class="btn btn-primary">+ Nouvelle commande</a>
  <?php endif; ?>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <form method="get" action="/commandes" data-filter-form class="row g-2 align-items-end">
      <input type="hidden" name="tri" value="<?= echapper($tri) ?>">
      <input type="hidden" name="ordre" value="<?= echapper($ordre) ?>">

      <div class="col-md-4">
        <label for="recherche-commandes" class="form-label small text-muted mb-1">Rechercher</label>
        <input id="recherche-commandes" name="q" type="search"
               class="form-control"
               placeholder="N° commande, client, employé ou statut..."
               value="<?= echapper($filtres['q'] ?? '') ?>"
               data-debounce-search
               data-debounce-ms="350">
      </div>

      <div class="col-md-2">
        <label for="filtre-statut" class="form-label small text-muted mb-1">Statut</label>
        <select id="filtre-statut" name="statut" class="form-select" data-auto-submit>
          <option value="">Tous</option>
          <?php foreach ($statutsDisponibles as $st): ?>
            <option value="<?= echapper($st) ?>" <?= (($filtres['statut'] ?? '') === $st) ? 'selected' : '' ?>>
              <?= echapper($st) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-2">
        <label for="filtre-date-debut" class="form-label small text-muted mb-1">Du</label>
        <input id="filtre-date-debut" name="date_debut" type="date"
               class="form-control"
               value="<?= echapper($filtres['date_debut'] ?? '') ?>"
               data-auto-submit>
      </div>

      <div class="col-md-2">
        <label for="filtre-date-fin" class="form-label small text-muted mb-1">Au</label>
        <input id="filtre-date-fin" name="date_fin" type="date"
               class="form-control"
               value="<?= echapper($filtres['date_fin'] ?? '') ?>"
               data-auto-submit>
      </div>

      <div class="col-md-2 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filtrer</button>
        <?php if ($filtresActifs || $tri !== 'id' || $ordre !== 'desc'): ?>
          <a href="/commandes" class="btn btn-outline-secondary" title="Réinitialiser">✕</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if (empty($commandes)): ?>
  <div class="card shadow-sm">
    <div class="card-body text-center py-5">
      <?php if ($filtresActifs): ?>
        <h2 class="h5 mb-2">Aucun résultat trouvé</h2>
        <p class="text-muted mb-3">Aucune commande ne correspond à votre recherche ou aux filtres sélectionnés (statut, date).</p>
        <a href="/commandes" class="btn btn-outline-primary">Réinitialiser la recherche et les filtres</a>
      <?php else: ?>
        <p class="text-muted mb-3">Aucune commande enregistrée pour le moment.</p>
        <?php if (!empty($peutCreer)): ?>
          <a href="/commandes/nouvelle" class="btn btn-primary">Créer une première commande</a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th><?= lienTri('/commandes', 'id', '#', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/commandes', 'date', 'Date', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/commandes', 'client', 'Client', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/commandes', 'employe', 'Employé', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/commandes', 'statut', 'Statut', $tri, $ordre, $filtres) ?></th>
            <th class="text-end"><?= lienTri('/commandes', 'total', 'Total', $tri, $ordre, $filtres) ?></th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($commandes as $c): ?>
            <tr>
              <td>#<?= (int)$c['id'] ?></td>
              <td><?= echapper($c['date_commande']) ?></td>
              <td><?= echapper($c['client_prenom'] . ' ' . $c['client_nom']) ?></td>
              <td><?= echapper($c['user_prenom'] . ' ' . $c['user_nom']) ?></td>
              <td>
                <span class="badge <?= $badgesStatut[$c['statut']] ?? 'bg-secondary' ?>">
                  <?= echapper($c['statut']) ?>
                </span>
              </td>
              <td class="text-end fw-semibold"><?= echapper(formaterPrix($c['total'])) ?></td>
              <td class="text-end">
                <a href="/commandes/<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php
    $paginationBaseUrl = '/commandes';
    $paginationParams = array_merge($filtres, ['tri' => $tri, 'ordre' => $ordre]);
    require __DIR__ . '/../partials/pagination.php';
  ?>
<?php endif; ?>

<script src="/js/liste-filtres.js" defer></script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
