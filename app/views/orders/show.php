<?php
$commande = $commande ?? [];
$lignes = $lignes ?? [];
$produits = $produits ?? [];
$peutModifier = $peutModifier ?? false;
require __DIR__ . '/../partials/header.php';
?>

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

<div class="card shadow-sm mb-3">
  <div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead class="table-light">
        <tr>
          <th>Produit</th>
          <th class="text-end">Prix unitaire</th>
          <th class="text-end">Quantité</th>
          <th class="text-end">Sous-total</th>
          <?php if (!empty($peutModifier)): ?>
            <th class="text-end">Actions</th>
          <?php endif; ?>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lignes as $l): ?>
          <tr>
            <td><?= echapper($l['produit_nom']) ?></td>
            <td class="text-end"><?= echapper(formaterPrix($l['unit_price'])) ?></td>
            <td class="text-end">
              <?php if (!empty($peutModifier)): ?>
                <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/lignes/<?= (int)$l['id'] ?>/modifier" class="d-inline-flex gap-1">
                  <input type="number" name="quantite" value="<?= (int)$l['quantite'] ?>" min="1" class="form-control form-control-sm" style="width: 75px;">
                  <button type="submit" class="btn btn-sm btn-outline-primary">OK</button>
                </form>
              <?php else: ?>
                <?= (int)$l['quantite'] ?>
              <?php endif; ?>
            </td>
            <td class="text-end"><?= echapper(formaterPrix($l['quantite'] * $l['unit_price'])) ?></td>
            <?php if (!empty($peutModifier)): ?>
              <td class="text-end">
                <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/lignes/<?= (int)$l['id'] ?>/supprimer" class="d-inline">
                  <button type="submit" class="btn btn-sm btn-outline-danger">Retirer</button>
                </form>
              </td>
            <?php endif; ?>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot class="table-light">
        <tr>
          <th colspan="3" class="text-end">Total commande :</th>
          <th class="text-end"><?= echapper(formaterPrix($commande['total'])) ?></th>
          <?php if (!empty($peutModifier)): ?><th></th><?php endif; ?>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<?php if (!empty($peutModifier)): ?>
  <div class="card shadow-sm">
    <div class="card-body">
      <h2 class="h6 mb-3">Ajouter un produit à cette commande</h2>
      <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/lignes/ajouter" class="row g-2 align-items-center">
        <div class="col-md-7">
          <select name="id_product" class="form-select" required>
            <option value="">-- Choisir un produit --</option>
            <?php foreach ($produits as $p): ?>
              <option value="<?= (int)$p['id'] ?>">
                <?= echapper($p['nom']) ?> (<?= echapper(formaterPrix($p['prix'])) ?>)
              </option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="col-md-3">
          <input type="number" name="quantite" class="form-control" min="1" value="1" required>
        </div>
        <div class="col-md-2">
          <button type="submit" class="btn btn-primary w-100">Ajouter</button>
        </div>
      </form>
    </div>
  </div>
<?php endif; ?>

<?php require __DIR__ . '/../partials/footer.php'; ?>
