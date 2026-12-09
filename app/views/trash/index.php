<?php require __DIR__ . '/../partials/header.php'; ?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item active" aria-current="page">Corbeille</li>
  </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h1 class="h3 mb-1">Corbeille et suppression définitive</h1>
    <p class="text-muted mb-0">Administration des éléments supprimés logiquement (<code>deleted_at</code>).</p>
  </div>
  <a href="/accueil" class="btn btn-outline-secondary">Retour à l'accueil</a>
</div>

<div class="alert alert-info">
  <strong>Règles sur les données liées :</strong>
  <ul class="mb-0 mt-1 small">
    <li><strong>Clients &amp; Produits :</strong> la suppression logique (<code>deleted_at</code>) préserve l'historique des commandes existantes ; la suppression définitive est <strong>bloquée</strong> si le client possède des commandes ou si le produit figure dans des lignes de commande.</li>
    <li><strong>Catégories :</strong> la suppression logique est <strong>bloquée</strong> tant que des produits actifs y sont rattachés ; la suppression définitive est <strong>bloquée</strong> si des produits (actifs ou en corbeille) la référencent.</li>
    <li><strong>Commandes :</strong> la suppression logique archive la commande ; la suppression définitive supprime la commande et ses lignes associées <strong>en cascade</strong>.</li>
  </ul>
</div>

<?php
  $totalCorbeille = count($clients) + count($produits) + count($categories) + count($commandes);
?>

<?php if ($totalCorbeille === 0): ?>
  <div class="card shadow-sm">
    <div class="card-body text-center py-5 text-muted">
      La corbeille est actuellement vide.
    </div>
  </div>
<?php else: ?>
  <div class="row g-4">
    <!-- Clients supprimés -->
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <h2 class="h5 mb-0">Clients supprimés</h2>
          <span class="badge bg-secondary"><?= count($clients) ?></span>
        </div>
        <?php if (empty($clients)): ?>
          <div class="card-body text-muted small">Aucun client dans la corbeille.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Nom</th>
                  <th>E-mail</th>
                  <th class="text-center">Commandes liées</th>
                  <th>Supprimé le</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($clients as $c): ?>
                  <tr>
                    <td>#<?= (int)$c['id'] ?></td>
                    <td class="fw-semibold"><?= echapper(trim(($c['prenom'] ?? '') . ' ' . $c['nom'])) ?></td>
                    <td><?= echapper($c['email'] ?: '—') ?></td>
                    <td class="text-center"><span class="badge bg-info text-dark"><?= (int)$c['nb_commandes'] ?></span></td>
                    <td><?= echapper($c['deleted_at']) ?></td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-1">
                        <form method="post" action="/corbeille/client/<?= (int)$c['id'] ?>/restaurer" class="m-0">
                          <button type="submit" class="btn btn-sm btn-outline-success">Restaurer</button>
                        </form>
                        <form method="post" action="/clients/<?= (int)$c['id'] ?>/supprimer-definitivement" class="m-0"
                              onsubmit="return confirm('Supprimer définitivement ce client de la base ? Action irréversible.');">
                          <input type="hidden" name="from" value="corbeille">
                          <button type="submit" class="btn btn-sm btn-danger">Supprimer définitivement</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Produits supprimés -->
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <h2 class="h5 mb-0">Produits supprimés</h2>
          <span class="badge bg-secondary"><?= count($produits) ?></span>
        </div>
        <?php if (empty($produits)): ?>
          <div class="card-body text-muted small">Aucun produit dans la corbeille.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Produit</th>
                  <th>Catégorie</th>
                  <th class="text-end">Prix</th>
                  <th class="text-center">Lignes liées</th>
                  <th>Supprimé le</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($produits as $p): ?>
                  <tr>
                    <td>#<?= (int)$p['id'] ?></td>
                    <td class="fw-semibold"><?= echapper($p['nom']) ?></td>
                    <td><?= echapper($p['category_nom']) ?></td>
                    <td class="text-end"><?= echapper(formaterPrix($p['prix'])) ?></td>
                    <td class="text-center"><span class="badge bg-info text-dark"><?= (int)$p['nb_lignes_commande'] ?></span></td>
                    <td><?= echapper($p['deleted_at']) ?></td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-1">
                        <form method="post" action="/corbeille/produit/<?= (int)$p['id'] ?>/restaurer" class="m-0">
                          <button type="submit" class="btn btn-sm btn-outline-success">Restaurer</button>
                        </form>
                        <form method="post" action="/produits/<?= (int)$p['id'] ?>/supprimer-definitivement" class="m-0"
                              onsubmit="return confirm('Supprimer définitivement ce produit de la base ? Action irréversible.');">
                          <input type="hidden" name="from" value="corbeille">
                          <button type="submit" class="btn btn-sm btn-danger">Supprimer définitivement</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Catégories supprimées -->
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <h2 class="h5 mb-0">Catégories supprimées</h2>
          <span class="badge bg-secondary"><?= count($categories) ?></span>
        </div>
        <?php if (empty($categories)): ?>
          <div class="card-body text-muted small">Aucune catégorie dans la corbeille.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Nom</th>
                  <th class="text-center">Produits liés</th>
                  <th>Supprimé le</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($categories as $cat): ?>
                  <tr>
                    <td>#<?= (int)$cat['id'] ?></td>
                    <td class="fw-semibold"><?= echapper($cat['nom']) ?></td>
                    <td class="text-center"><span class="badge bg-info text-dark"><?= (int)$cat['nb_produits'] ?></span></td>
                    <td><?= echapper($cat['deleted_at']) ?></td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-1">
                        <form method="post" action="/corbeille/categorie/<?= (int)$cat['id'] ?>/restaurer" class="m-0">
                          <button type="submit" class="btn btn-sm btn-outline-success">Restaurer</button>
                        </form>
                        <form method="post" action="/categories/<?= (int)$cat['id'] ?>/supprimer-definitivement" class="m-0"
                              onsubmit="return confirm('Supprimer définitivement cette catégorie de la base ? Action irréversible.');">
                          <input type="hidden" name="from" value="corbeille">
                          <button type="submit" class="btn btn-sm btn-danger">Supprimer définitivement</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Commandes supprimées -->
    <div class="col-12">
      <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
          <h2 class="h5 mb-0">Commandes supprimées</h2>
          <span class="badge bg-secondary"><?= count($commandes) ?></span>
        </div>
        <?php if (empty($commandes)): ?>
          <div class="card-body text-muted small">Aucune commande dans la corbeille.</div>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
              <thead class="table-light">
                <tr>
                  <th>#</th>
                  <th>Client</th>
                  <th>Statut</th>
                  <th class="text-end">Total</th>
                  <th class="text-center">Lignes</th>
                  <th>Supprimé le</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($commandes as $cmd): ?>
                  <tr>
                    <td>#<?= (int)$cmd['id'] ?></td>
                    <td class="fw-semibold"><?= echapper(trim(($cmd['client_prenom'] ?? '') . ' ' . $cmd['client_nom'])) ?></td>
                    <td><span class="badge bg-secondary"><?= echapper($cmd['statut']) ?></span></td>
                    <td class="text-end"><?= echapper(formaterPrix($cmd['total'])) ?></td>
                    <td class="text-center"><span class="badge bg-info text-dark"><?= (int)$cmd['nb_lignes'] ?></span></td>
                    <td><?= echapper($cmd['deleted_at']) ?></td>
                    <td class="text-end">
                      <div class="d-inline-flex gap-1">
                        <form method="post" action="/corbeille/commande/<?= (int)$cmd['id'] ?>/restaurer" class="m-0">
                          <button type="submit" class="btn btn-sm btn-outline-success">Restaurer</button>
                        </form>
                        <form method="post" action="/commandes/<?= (int)$cmd['id'] ?>/supprimer-definitivement" class="m-0"
                              onsubmit="return confirm('Supprimer définitivement cette commande et toutes ses lignes (cascade) ? Action irréversible.');">
                          <input type="hidden" name="from" value="corbeille">
                          <button type="submit" class="btn btn-sm btn-danger">Supprimer définitivement</button>
                        </form>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>

