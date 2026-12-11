<?php
$filtres = $filtres ?? ['q' => '', 'categorie' => ''];
$tri = $tri ?? 'id';
$ordre = $ordre ?? 'desc';
$filtresActifs = $filtresActifs ?? false;
$pagination = $pagination ?? ['total' => count($produits), 'page' => 1, 'parPage' => 5, 'totalPages' => 1];
require __DIR__ . '/../partials/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">Produits</li>
  </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Liste des produits</h1>
    <p class="text-muted mb-0">
      <?= (int)$pagination['total'] ?> produit(s) trouvé(s)
      <?php if ($filtresActifs): ?>
        — <a href="/produits">Réinitialiser les filtres</a>
      <?php endif; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="/categories" class="btn btn-outline-secondary">Catégories</a>
    <?php if (!empty($peutEditer)): ?>
      <a href="/produits/nouveau" class="btn btn-primary">+ Nouveau produit</a>
    <?php endif; ?>
  </div>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <form method="get" action="/produits" data-filter-form class="row g-2 align-items-end">
      <input type="hidden" name="tri" value="<?= echapper($tri) ?>">
      <input type="hidden" name="ordre" value="<?= echapper($ordre) ?>">

      <div class="col-md-5">
        <label for="recherche-produits" class="form-label small text-muted mb-1">Rechercher</label>
        <input id="recherche-produits" name="q" type="search"
               class="form-control"
               placeholder="Nom, marque, description ou catégorie..."
               value="<?= echapper($filtres['q'] ?? '') ?>"
               data-debounce-search
               data-debounce-ms="350">
      </div>

      <div class="col-md-4">
        <label for="filtre-categorie" class="form-label small text-muted mb-1">Catégorie</label>
        <select id="filtre-categorie" name="categorie" class="form-select" data-auto-submit>
          <option value="">Toutes les catégories</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?= (int)$cat['id'] ?>" <?= ((string)$categorieActive === (string)$cat['id']) ? 'selected' : '' ?>>
              <?= echapper($cat['nom']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="col-md-3 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-grow-1">Filtrer</button>
        <?php if ($filtresActifs || $tri !== 'id' || $ordre !== 'desc'): ?>
          <a href="/produits" class="btn btn-outline-secondary">Réinitialiser</a>
        <?php endif; ?>
      </div>
    </form>
  </div>
</div>

<?php if (empty($produits)): ?>
  <div class="card shadow-sm">
    <div class="card-body text-center py-5">
      <?php if ($filtresActifs): ?>
        <h2 class="h5 mb-2">Aucun résultat trouvé</h2>
        <p class="text-muted mb-3">Aucun produit ne correspond à votre recherche ou à la catégorie sélectionnée.</p>
        <a href="/produits" class="btn btn-outline-primary">Réinitialiser la recherche et les filtres</a>
      <?php else: ?>
        <p class="text-muted mb-3">Aucun produit enregistré pour le moment.</p>
        <?php if (!empty($peutEditer)): ?>
          <a href="/produits/nouveau" class="btn btn-primary">Ajouter un premier produit</a>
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
            <th>Image</th>
            <th><?= lienTri('/produits', 'id', '#', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/produits', 'nom', 'Produit', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/produits', 'marque', 'Marque', $tri, $ordre, $filtres) ?></th>
            <th><?= lienTri('/produits', 'categorie', 'Catégorie', $tri, $ordre, $filtres) ?></th>
            <th class="text-end"><?= lienTri('/produits', 'prix', 'Prix', $tri, $ordre, $filtres) ?></th>
            <th class="text-center"><?= lienTri('/produits', 'stock', 'Stock', $tri, $ordre, $filtres) ?></th>
            <th class="text-end">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($produits as $p): ?>
            <?php
              $stock = (int)$p['stock'];
              if ($stock === 0) {
                $badgeStock = 'bg-danger';
                $libelleStock = 'Rupture (0)';
              } elseif ($stock <= 5) {
                $badgeStock = 'bg-warning text-dark';
                $libelleStock = 'Faible (' . $stock . ')';
              } else {
                $badgeStock = 'bg-success';
                $libelleStock = $stock . ' en stock';
              }
            ?>
            <tr>
              <td>
                <?php
                  $image = basename(str_replace('\\', '/', (string)($p['image'] ?? '')));
                  $imagePath = dirname(__DIR__, 3) . '/public/assets/images/' . $image;
                ?>
                <?php if ($image !== '' && is_file($imagePath)): ?>
                  <img src="/assets/images/<?= rawurlencode($image) ?>" alt="<?= echapper($p['nom']) ?>"
                       width="64" height="64" class="rounded" style="object-fit: contain">
                <?php else: ?>
                  <span class="text-muted">—</span>
                <?php endif; ?>
              </td>
              <td class="text-muted"><?= (int)$p['id'] ?></td>
              <td>
                <a href="/produits/<?= (int)$p['id'] ?>" class="fw-semibold text-decoration-none">
                  <?= echapper($p['nom']) ?>
                </a>
              </td>
              <td><?= echapper($p['marque'] ?: '—') ?></td>
              <td>
                <span class="badge bg-info text-dark"><?= echapper($p['category_nom']) ?></span>
              </td>
              <td class="text-end fw-semibold"><?= echapper(formaterPrix($p['prix'])) ?></td>
              <td class="text-center">
                <span class="badge <?= $badgeStock ?>"><?= echapper($libelleStock) ?></span>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <a href="/produits/<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a>
                  <?php if (!empty($peutEditer)): ?>
                    <a href="/produits/<?= (int)$p['id'] ?>/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
                    <form method="post" action="/produits/<?= (int)$p['id'] ?>/supprimer" class="d-inline m-0"
                          onsubmit="return confirm('Placer ce produit dans la corbeille ?');">
                      <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
                    </form>
                  <?php endif; ?>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php
    $paginationBaseUrl = '/produits';
    $paginationParams = array_merge($filtres, ['tri' => $tri, 'ordre' => $ordre]);
    require __DIR__ . '/../partials/pagination.php';
  ?>
<?php endif; ?>

<script src="/js/liste-filtres.js" defer></script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
