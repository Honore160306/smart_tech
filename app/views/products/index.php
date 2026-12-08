<?php require __DIR__ . '/../partials/header.php'; ?>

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
      <?= count($produits) ?> produit(s) affiché(s)
      <?php if ($categorieActive !== null): ?>
        — <a href="/produits">Afficher toutes les catégories</a>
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

<?php if (!empty($categories)): ?>
  <div class="mb-3 d-flex flex-wrap gap-1">
    <a href="/produits" class="btn btn-sm <?= ($categorieActive === null) ? 'btn-dark' : 'btn-outline-secondary' ?>">
      Toutes
    </a>
    <?php foreach ($categories as $cat): ?>
      <a href="/produits?categorie=<?= (int)$cat['id'] ?>"
         class="btn btn-sm <?= ($categorieActive === (int)$cat['id']) ? 'btn-dark' : 'btn-outline-secondary' ?>">
        <?= echapper($cat['nom']) ?>
      </a>
    <?php endforeach; ?>
  </div>
<?php endif; ?>

<?php if (empty($produits)): ?>
  <div class="card shadow-sm">
    <div class="card-body text-center py-5">
      <p class="text-muted mb-3">Aucun produit enregistré pour le moment.</p>
      <?php if (!empty($peutEditer)): ?>
        <a href="/produits/nouveau" class="btn btn-primary">Ajouter un premier produit</a>
      <?php endif; ?>
    </div>
  </div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Produit</th>
            <th>Marque</th>
            <th>Catégorie</th>
            <th class="text-end">Prix</th>
            <th class="text-center">Stock</th>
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
                <a href="/produits/<?= (int)$p['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a>
                <?php if (!empty($peutEditer)): ?>
                  <a href="/produits/<?= (int)$p['id'] ?>/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
