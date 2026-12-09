<?php require __DIR__ . '/../partials/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/clients">Clients</a></li>
    <li class="breadcrumb-item active" aria-current="page"><?= echapper(trim(($client['prenom'] ?? '') . ' ' . $client['nom'])) ?></li>
  </ol>
</nav>

<div class="card shadow-sm">
  <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
    <div>
      <span class="badge bg-secondary mb-1">Client #<?= (int)$client['id'] ?></span>
      <h1 class="h3 mb-0"><?= echapper(trim(($client['prenom'] ?? '') . ' ' . $client['nom'])) ?></h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <a href="/clients" class="btn btn-outline-secondary">Retour à la liste</a>
      <a href="/clients/<?= (int)$client['id'] ?>/modifier" class="btn btn-primary">Modifier</a>
      <form method="post" action="/clients/<?= (int)$client['id'] ?>/supprimer" class="m-0"
            onsubmit="return confirm('Placer ce client dans la corbeille ?');">
        <button type="submit" class="btn btn-outline-danger">Supprimer</button>
      </form>
      <?php if (class_exists('AuthService') && AuthService::estAdmin()): ?>
        <form method="post" action="/clients/<?= (int)$client['id'] ?>/supprimer-definitivement" class="m-0"
              onsubmit="return confirm('Supprimer définitivement ce client de la base ? Action irréversible.');">
          <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
        </form>
      <?php endif; ?>
    </div>
  </div>

  <div class="card-body">
    <dl class="row mb-0">
      <dt class="col-sm-3 text-muted">Nom</dt>
      <dd class="col-sm-9"><?= echapper($client['nom']) ?></dd>

      <dt class="col-sm-3 text-muted">Prénom</dt>
      <dd class="col-sm-9"><?= echapper($client['prenom'] ?: '—') ?></dd>

      <dt class="col-sm-3 text-muted">E-mail</dt>
      <dd class="col-sm-9"><?= echapper($client['email'] ?: '—') ?></dd>

      <dt class="col-sm-3 text-muted">Téléphone</dt>
      <dd class="col-sm-9"><?= echapper($client['telephone'] ?: '—') ?></dd>

      <dt class="col-sm-3 text-muted">Adresse</dt>
      <dd class="col-sm-9"><?= echapper($client['adresse'] ?: '—') ?></dd>

      <dt class="col-sm-3 text-muted">Commandes associées</dt>
      <dd class="col-sm-9">
        <span class="badge bg-info text-dark"><?= (int)($client['nb_commandes'] ?? 0) ?> commande(s)</span>
      </dd>

      <dt class="col-sm-3 text-muted">Date de création</dt>
      <dd class="col-sm-9"><?= echapper($client['date_creation'] ?? '—') ?></dd>
    </dl>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
