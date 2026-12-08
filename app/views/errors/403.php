<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center mt-4">
  <div class="col-md-7">
    <div class="card border-danger shadow-sm">
      <div class="card-header bg-danger text-white">
        <h1 class="h5 mb-0">Accès refusé (403)</h1>
      </div>
      <div class="card-body">
        <p class="mb-3"><?= echapper($message ?? "Vous n'avez pas les droits nécessaires pour accéder à cette ressource.") ?></p>
        <div class="d-flex gap-2">
          <a href="/produits" class="btn btn-primary">Retour aux produits</a>
          <a href="/accueil" class="btn btn-outline-secondary">Accueil</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
