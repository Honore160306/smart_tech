<?php require __DIR__ . '/../partials/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/produits">Produits</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= echapper($produit['nom']) ?></li>
  </ol>
</nav>

<?php
  $stock = (int)$produit['stock'];
  if ($stock === 0) {
    $badgeStock = 'bg-danger';
    $etatStock = 'Rupture de stock (0 unité)';
  } elseif ($stock <= 5) {
    $badgeStock = 'bg-warning text-dark';
    $etatStock = 'Stock faible (' . $stock . ' unités)';
  } else {
    $badgeStock = 'bg-success';
    $etatStock = 'Disponible (' . $stock . ' unités)';
  }
?>

<div class="card shadow-sm">
  <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <div>
      <span class="badge bg-info text-dark mb-1"><?= echapper($produit['category_nom']) ?></span>
      <h1 class="h3 mb-0"><?= echapper($produit['nom']) ?></h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="/produits" class="btn btn-outline-secondary">Retour à la liste</a>
      <?php if (!empty($peutEditer)): ?>
        <a href="/produits/<?= (int)$produit['id'] ?>/modifier" class="btn btn-primary">Modifier le produit</a>
        <form method="post" action="/produits/<?= (int)$produit['id'] ?>/supprimer" class="m-0"
              onsubmit="return confirm('Placer ce produit dans la corbeille ?');">
          <button type="submit" class="btn btn-outline-danger">Supprimer</button>
        </form>
      <?php endif; ?>
      <?php if (class_exists('AuthService') && AuthService::estAdmin()): ?>
        <form method="post" action="/produits/<?= (int)$produit['id'] ?>/supprimer-definitivement" class="m-0"
              onsubmit="return confirm('Supprimer définitivement ce produit ? Action irréversible.');">
          <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="card-body">
    <div class="row g-4">
      <div class="col-md-8">
        <h2 class="h6 text-uppercase text-muted">Description</h2>
        <p class="mb-4">
          <?= $produit['description'] !== null && $produit['description'] !== ''
            ? nl2br(echapper($produit['description']))
            : '<span class="text-muted">Aucune description renseignée.</span>' ?>
        </p>

        <dl class="row mb-0">
          <dt class="col-sm-4 text-muted">Référence</dt>
          <dd class="col-sm-8">#<?= (int)$produit['id'] ?></dd>

          <dt class="col-sm-4 text-muted">Marque</dt>
          <dd class="col-sm-8"><?= echapper($produit['marque'] ?: 'Non précisée') ?></dd>

          <dt class="col-sm-4 text-muted">Catégorie</dt>
          <dd class="col-sm-8">
            <a href="/produits?categorie=<?= (int)$produit['id_category'] ?>" class="text-decoration-none">
              <?= echapper($produit['category_nom']) ?>
            </a>
          </dd>

          <dt class="col-sm-4 text-muted">Date d'ajout</dt>
          <dd class="col-sm-8"><?= echapper($produit['date_ajout'] ?? '—') ?></dd>
        </dl>
      </div>

      <div class="col-md-4">
        <?php
          $image = basename(str_replace('\\', '/', (string)($produit['image'] ?? '')));
          $imagePath = dirname(__DIR__, 3) . '/public/assets/images/' . $image;
        ?>
        <?php if ($image !== '' && is_file($imagePath)): ?>
          <img src="/assets/images/<?= rawurlencode($image) ?>" alt="<?= echapper($produit['nom']) ?>"
               class="img-fluid rounded border bg-white mb-3 p-2" style="height: 280px; width: 100%; object-fit: contain">
        <?php endif; ?>
        <div class="border rounded p-3 bg-light">
          <div class="text-muted small mb-1">Prix unitaire</div>
          <div class="fs-3 fw-bold text-primary mb-3"><?= echapper(formaterPrix($produit['prix'])) ?></div>

          <div class="text-muted small mb-1">État du stock</div>
          <div>
            <span class="badge <?= $badgeStock ?> fs-6"><?= echapper($etatStock) ?></span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
