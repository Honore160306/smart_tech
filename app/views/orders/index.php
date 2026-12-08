<?php require __DIR__ . '/../partials/header.php'; ?>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Liste des commandes</h1>
  <a href="/commandes/nouvelle" class="btn btn-primary">+ Nouvelle commande</a>
</div>

<?php if (empty($commandes)): ?>
  <div class="alert alert-info">Aucune commande enregistrée.</div>
<?php else: ?>
  <div class="card shadow-sm">
    <div class="table-responsive">
      <table class="table table-hover align-middle mb-0">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Date</th>
            <th>Client</th>
            <th>Employé</th>
            <th>Statut</th>
            <th class="text-end">Total</th>
            <th class="text-end">Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($commandes as $c): ?>
            <tr>
              <td>#<?= (int)$c['id'] ?></td>
              <td><?= echapper($c['date_commande']) ?></td>
              <td><?= echapper($c['client_prenom'] . ' ' . $c['client_nom']) ?></td>
              <td><?= echapper($c['user_prenom'] . ' ' . $c['user_nom']) ?></td>
              <td><span class="badge bg-secondary"><?= echapper($c['statut']) ?></span></td>
              <td class="text-end fw-semibold"><?= echapper(formaterPrix($c['total'])) ?></td>
              <td class="text-end">
                <a href="/commandes/<?= (int)$c['id'] ?>" class="btn btn-sm btn-outline-primary">Détail</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
