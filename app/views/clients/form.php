<?php require __DIR__ . '/../partials/header.php'; ?>

<?php
  $estModification = ($mode === 'modification');
  $actionUrl = $estModification ? '/clients/' . (int)$clientId . '/modifier' : '/clients/nouveau';
  $titrePage = $estModification ? 'Modifier le client' : 'Nouveau client';
  $libelleBouton = $estModification ? 'Enregistrer les modifications' : 'Créer le client';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/clients">Clients</a></li>
    <?php if ($estModification): ?>
      <li class="breadcrumb-item"><a href="/clients/<?= (int)$clientId ?>">#<?= (int)$clientId ?></a></li>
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

        <form method="post" action="<?= echapper($actionUrl) ?>" novalidate
              onsubmit="const b=this.querySelector('button[type=submit]'); b.disabled=true; b.textContent='Enregistrement...';">

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="nom" class="form-label">Nom <span class="text-danger">*</span></label>
              <input id="nom" name="nom" type="text"
                     class="form-control <?= classeInvalide($errors, 'nom') ?>"
                     value="<?= echapper($values['nom'] ?? '') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['nom'] ?? '') ?></div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="prenom" class="form-label">Prénom <span class="text-danger">*</span></label>
              <input id="prenom" name="prenom" type="text"
                     class="form-control <?= classeInvalide($errors, 'prenom') ?>"
                     value="<?= echapper($values['prenom'] ?? '') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['prenom'] ?? '') ?></div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label for="email" class="form-label">E-mail <span class="text-danger">*</span></label>
              <input id="email" name="email" type="email"
                     class="form-control <?= classeInvalide($errors, 'email') ?>"
                     value="<?= echapper($values['email'] ?? '') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['email'] ?? '') ?></div>
            </div>

            <div class="col-md-6 mb-3">
              <label for="telephone" class="form-label">Téléphone <span class="text-danger">*</span></label>
              <input id="telephone" name="telephone" type="text"
                     class="form-control <?= classeInvalide($errors, 'telephone') ?>"
                     value="<?= echapper($values['telephone'] ?? '') ?>" required>
              <div class="invalid-feedback"><?= echapper($errors['telephone'] ?? '') ?></div>
            </div>
          </div>

          <div class="mb-4">
            <label for="adresse" class="form-label">Adresse <span class="text-danger">*</span></label>
            <input id="adresse" name="adresse" type="text"
                   class="form-control <?= classeInvalide($errors, 'adresse') ?>"
                   value="<?= echapper($values['adresse'] ?? '') ?>" required>
            <div class="invalid-feedback"><?= echapper($errors['adresse'] ?? '') ?></div>
          </div>

          <div class="d-flex justify-content-between">
            <a href="<?= $estModification ? '/clients/' . (int)$clientId : '/clients' ?>"
               class="btn btn-outline-secondary">Annuler</a>
            <button type="submit" class="btn btn-primary"><?= echapper($libelleBouton) ?></button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
