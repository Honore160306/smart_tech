<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="row justify-content-center mt-4">
  <div class="col-md-7">
    <div class="card border-warning shadow-sm">
      <div class="card-header bg-warning text-dark">
        <h1 class="h5 mb-0">Page ou ressource introuvable (404)</h1>
      </div>
      <div class="card-body">
        <p class="mb-3"><?= echapper($message ?? "La ressource demandée n'existe pas.") ?></p>
        <div class="d-flex gap-2">
          <a href="/produits" class="btn btn-primary">Retour aux produits</a>
          <a href="/accueil" class="btn btn-outline-secondary">Accueil</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
