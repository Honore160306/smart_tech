<?php require __DIR__ . '/../partials/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/categories">Catégories</a></li>
    <li class="breadcrumb-item active" aria-current="page">Modifier</li>
  </ol>
</nav>

<div class="row justify-content-center">
  <div class="col-md-6">
    <div class="card shadow-sm">
      <div class="card-header bg-white py-3">
        <h1 class="h4 mb-0">Modifier la catégorie</h1>
      </div>
      <div class="card-body">
        <form method="post" action="/categories/<?= (int)$categorie['id'] ?>/modifier" novalidate
              onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Enregistrement...';">
          <div class="mb-3">
            <label for="nom" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
            <input id="nom" name="nom" type="text"
                   class="form-control <?= classeInvalide($errors, 'nom') ?>"
                   value="<?= echapper($values['nom'] ?? '') ?>" required>
            <div class="invalid-feedback"><?= echapper($errors['nom'] ?? '') ?></div>
          </div>
          <div class="d-flex justify-content-between">
            <a href="/categories" class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary">Enregistrer</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
