<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <h1 class="h3 mb-2">Bienvenue, <?= echapper(($utilisateur['prenom'] ?? '') . ' ' . ($utilisateur['nom'] ?? '')) ?></h1>
    <p class="text-muted mb-0">
      Connecté en tant que <span class="badge bg-primary"><?= echapper($utilisateur['role'] ?? '') ?></span>
      <?php if (!empty($peutEditer)): ?>
        — Vous disposez des droits de lecture et d'écriture sur les produits et catégories.
      <?php else: ?>
        — Vous disposez des droits de lecture sur le catalogue des produits et catégories.
      <?php endif; ?>
    </p>
  </div>
</div>

<div class="row g-3">
  <?php if (!empty($peutGererClients)): ?>
    <div class="col-md-6 col-lg-3">
      <div class="card h-100 shadow-sm">
        <div class="card-body d-flex flex-column">
          <h2 class="h5">Clients</h2>
          <p class="text-muted flex-grow-1">Gérer les fiches clients : liste, détail, création, modification et suppression.</p>
          <div class="d-flex gap-2">
            <a href="/clients" class="btn btn-outline-primary">Voir les clients</a>
            <a href="/clients/nouveau" class="btn btn-primary">Nouveau</a>
          </div>
        </div>
      </div>
    </div>
  <?php endif; ?>
  <div class="col-md-6 <?= !empty($peutGererClients) ? 'col-lg-3' : 'col-lg-4' ?>">
    <div class="card h-100 shadow-sm">
      <div class="card-body d-flex flex-column">
        <h2 class="h5">Catalogue des produits</h2>
        <p class="text-muted flex-grow-1">Consulter la liste des produits avec leur catégorie, prix et niveau de stock.</p>
        <div class="d-flex gap-2">
          <a href="/produits" class="btn btn-primary">Voir les produits</a>
          <?php if (!empty($peutEditer)): ?>
            <a href="/produits/nouveau" class="btn btn-outline-primary">Nouveau produit</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 <?= !empty($peutGererClients) ? 'col-lg-3' : 'col-lg-4' ?>">
    <div class="card h-100 shadow-sm">
      <div class="card-body d-flex flex-column">
        <h2 class="h5">Catégories</h2>
        <p class="text-muted flex-grow-1">Consulter les catégories de matériel informatique et le nombre de produits associés.</p>
        <div>
          <a href="/categories" class="btn btn-outline-secondary">Voir les catégories</a>
        </div>
      </div>
    </div>
  </div>
  <div class="col-md-6 <?= !empty($peutGererClients) ? 'col-lg-3' : 'col-lg-4' ?>">
    <div class="card h-100 shadow-sm">
      <div class="card-body d-flex flex-column">
        <h2 class="h5">Commandes</h2>
        <p class="text-muted flex-grow-1">Consulter les commandes clients, leurs lignes et leur montant total.</p>
        <div class="d-flex gap-2">
          <a href="/commandes" class="btn btn-outline-primary">Voir les commandes</a>
          <?php if (!empty($peutCreerCommande)): ?>
            <a href="/commandes/nouvelle" class="btn btn-primary">Nouvelle commande</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
