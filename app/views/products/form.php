<?php require __DIR__ . '/../partials/header.php'; ?>

<?php
  $estModification = ($mode === 'modification');
  $actionUrl = $estModification ? '/produits/' . (int)$produitId . '/modifier' : '/produits/nouveau';
  $titrePage = $estModification ? 'Modifier le produit' : 'Nouveau produit';
  $libelleBouton = $estModification ? 'Enregistrer les modifications' : 'Créer le produit';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/produits">Produits</a></li>
    <?php if ($estModification): ?>
      <li class="breadcrumb-item"><a href="/produits/<?= (int)$produitId ?>">#<?= (int)$produitId ?></a></li>
      <li class="breadcrumb-item active" aria-current="page">Modifier</li>
    <?php else: ?>
      <li class="breadcrumb-item active" aria-current="page">Nouveau</li>
    <?php endif; ?>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-lg-8">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h1 class="h4 mb-0"><?= echapper($titrePage) ?></h1>
      </div>
      <div class="card-body">

        <?php if (!empty($globalError)): ?>
          <div class="alert alert-danger"><?= echapper($globalError) ?></div>
        <?php endif; ?>

        <form method="post" action="<?= echapper($actionUrl) ?>" enctype="multipart/form-data" novalidate
              onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Enregistrement...';">

          <div class="mb-3">
            <label for="nom" class="form-label">Nom du produit <span class="text-danger">*</span></label>
            <input id="nom" name="nom" type="text"
                   class="form-control <?= classeInvalide($errors, 'nom') ?>"
                   value="<?= echapper($values['nom'] ?? '') ?>" required>
            <div class="invalid-feedback"><?= echapper($errors['nom'] ?? '') ?></div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="id_category" class="form-label">Catégorie <span class="text-danger">*</span></label>
              <select id="id_category" name="id_category"
                      class="form-select <?= classeInvalide($errors, 'id_category') ?>" required>
                <option value="">-- Choisir une catégorie --</option>
                <?php foreach ($categories as $cat): ?>
                  <option value="<?= (int)$cat['id'] ?>"
                    <?= ((string)($values['id_category'] ?? '') === (string)$cat['id']) ? 'selected' : '' ?>>
                    <?= echapper($cat['nom']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <div class="invalid-feedback"><?= echapper($errors['id_category'] ?? '') ?></div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="marque" class="form-label">Marque</label>
              <input id="marque" name="marque" type="text"
                     class="form-control <?= classeInvalide($errors, 'marque') ?>"
                     value="<?= echapper($values['marque'] ?? '') ?>">
              <div class="invalid-feedback"><?= echapper($errors['marque'] ?? '') ?></div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="prix" class="form-label">Prix (Ar) <span class="text-danger">*</span></label>
              <input id="prix" name="prix" type="number" step="0.01" min="0.01"
                     class="form-control <?= classeInvalide($errors, 'prix') ?>"
                     value="<?= echapper($values['prix'] ?? '') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['prix'] ?? '') ?></div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="stock" class="form-label">Stock <span class="text-danger">*</span></label>
              <input id="stock" name="stock" type="number" step="1" min="0"
                     class="form-control <?= classeInvalide($errors, 'stock') ?>"
                     value="<?= echapper($values['stock'] ?? '0') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['stock'] ?? '') ?></div>
            </div>
          </div>

          <div class="mb-3">
            <label for="image" class="form-label">Image du produit (JPG, PNG ou WEBP, 5 Mo maximum)</label>
            <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp"
                   class="form-control <?= classeInvalide($errors, 'image') ?>">
            <?php if ($estModification && !empty($values['image'])): ?>
              <div class="form-text">Image actuelle : <?= echapper($values['image']) ?>. Laissez vide pour la conserver.</div>
            <?php endif; ?>
            <div class="invalid-feedback"><?= echapper($errors['image'] ?? '') ?></div>
          </div>

          <div class="mb-4">
            <label for="description" class="form-label">Description</label>
            <textarea id="description" name="description" rows="4"
                      class="form-control <?= classeInvalide($errors, 'description') ?>"><?= echapper($values['description'] ?? '') ?></textarea>
            <div class="invalid-feedback"><?= echapper($errors['description'] ?? '') ?></div>
          </div>

          <div class="d-flex justify-content-between">
            <a href="<?= $estModification ? '/produits/' . (int)$produitId : '/produits' ?>"
               class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><?= echapper($libelleBouton) ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
