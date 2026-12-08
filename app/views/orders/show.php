<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Commande #<?= (int)$commande['id'] ?></h1>
  <a href="/commandes" class="btn btn-outline-secondary btn-sm">Retour à la liste</a>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <p class="mb-1"><strong>Client :</strong> <?= echapper($commande['client_prenom'] . ' ' . $commande['client_nom']) ?> (<?= echapper($commande['client_tel'] ?? '') ?>)</p>
    <p class="mb-1"><strong>Créée par :</strong> <?= echapper($commande['user_prenom'] . ' ' . $commande['user_nom']) ?></p>
    <p class="mb-1"><strong>Date :</strong> <?= echapper($commande['date_commande']) ?></p>
    <p class="mb-0"><strong>Statut :</strong> <span class="badge bg-secondary"><?= echapper($commande['statut']) ?></span></p>
  </div>
</div>

<div class="card shadow-sm">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Produit</th>
          <th class="text-end">Prix unitaire</th>
          <th class="text-end">Quantité</th>
          <th class="text-end">Sous-total</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l): ?>
          <tr>
            <td><?= echapper($l['produit_nom']) ?></td>
            <td class="text-end"><?= echapper(formaterPrix($l['unit_price'])) ?></td>
            <td class="text-end"><?= (int)$l['quantite'] ?></td>
            <td class="text-end"><?= echapper(formaterPrix($l['quantite'] * $l['unit_price'])) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="3" class="text-end">Total commande :</th>
          <th class="text-end"><?= echapper(formaterPrix($commande['total'])) ?></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php require __DIR__ . '/../partials/footer.php'; ?>
