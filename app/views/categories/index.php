<?php
$pagination = $pagination ?? ['total' => count($categories), 'page' => 1, 'parPage' => 5, 'totalPages' => 1];
require __DIR__ . '/../partials/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">Catégories</li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Catégories de produits</h1>
  <a href="/produits" class="btn btn-outline-primary">Voir les produits</a>
</div>

<div class="row g-4">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <?php if (empty($categories)): ?>
        <div class="card-body text-center text-muted py-4">
          Aucune catégorie enregistrée.
        </div>
      <?php else: ?>
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
              <tr>
                <th>#</th>
                <th>Nom</th>
                <th class="text-center">Produits</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($categories as $cat): ?>
                <tr>
                  <td class="text-muted"><?= (int)$cat['id'] ?></td>
                  <td class="fw-semibold"><?= echapper($cat['nom']) ?></td>
                  <td class="text-center">
                    <span class="badge bg-secondary"><?= (int)$cat['nb_produits'] ?></span>
                  </td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <a href="/produits?categorie=<?= (int)$cat['id'] ?>" class="btn btn-sm btn-outline-primary">Produits</a>
                      <?php if (!empty($peutEditer)): ?>
                        <a href="/categories/<?= (int)$cat['id'] ?>/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
                        <form method="post" action="/categories/<?= (int)$cat['id'] ?>/supprimer" class="d-inline m-0"
                              onsubmit="return confirm('Placer cette catégorie dans la corbeille ?');">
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
      <?php endif; ?>
    </div>

    <?php
      $paginationBaseUrl = '/categories';
      $paginationParams = [];
      require __DIR__ . '/../partials/pagination.php';
    ?>
  </div>

  <?php if (!empty($peutEditer)): ?>
    <div class="col-lg-4">
      <div class="card shadow-sm">
        <div class="card-header bg-white py-3">
          <h2 class="h5 mb-0">Nouvelle catégorie</h2>
        </div>
        <div class="card-body">
          <form method="post" action="/categories/nouveau" novalidate
                onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Ajout...';">
            <div class="mb-3">
              <label for="nom" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
              <input id="nom" name="nom" type="text"
                     class="form-control <?= classeInvalide($errors, 'nom') ?>"
                     value="<?= echapper($values['nom'] ?? '') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['nom'] ?? '') ?></div>
            </div>
            <button type="submit" class="btn btn-primary w-100">Ajouter la catégorie</button>
          </form>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
