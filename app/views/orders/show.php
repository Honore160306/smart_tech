<?php
$commande = $commande ?? [];
$lignes = $lignes ?? [];
$produits = $produits ?? [];
$peutModifier = $peutModifier ?? false;
$peutChangerStatut = $peutChangerStatut ?? false;
$peutAnnuler = $peutAnnuler ?? false;
$peutSupprimer = $peutSupprimer ?? false;
$badgesStatut = [
  'EN_ATTENTE' => 'bg-warning text-dark',
  'VALIDEE' => 'bg-primary',
  'LIVREE' => 'bg-success',
  'ANNULEE' => 'bg-danger',
];
require __DIR__ . '/../partials/header.php';
?>

<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb">
    <li class="breadcrumb-item"><a href="/accueil">Accueil</a></li>
    <li class="breadcrumb-item"><a href="/commandes">Commandes</a></li>
    <li class="breadcrumb-item active" aria-current="page">Commande #<?= (int)$commande['id'] ?></li>
  </ol>
</nav>

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Commande #<?= (int)$commande['id'] ?></h1>
  <a href="<?= echapper($_SESSION['retour_commandes'] ?? '/commandes') ?>" class="btn btn-outline-secondary btn-sm">Retour à la liste</a>
</div>

<div class="card shadow-sm mb-3">
  <div class="card-body">
    <p class="mb-1"><strong>Client :</strong> <?= echapper($commande['client_prenom'] . ' ' . $commande['client_nom']) ?> (<?= echapper($commande['client_tel'] ?? '') ?>)</p>
    <p class="mb-1"><strong>Créée par :</strong> <?= echapper($commande['user_prenom'] . ' ' . $commande['user_nom']) ?></p>
    <p class="mb-1"><strong>Date :</strong> <?= echapper($commande['date_commande']) ?></p>
    <p class="mb-0">
      <strong>Statut :</strong>
      <span class="badge <?= $badgesStatut[$commande['statut']] ?? 'bg-secondary' ?>"><?= echapper($commande['statut']) ?></span>
    </p>

    <?php if ($peutChangerStatut || $peutAnnuler || $peutSupprimer || (class_exists('AuthService') && AuthService::estAdmin())): ?>
      <div class="d-flex flex-wrap gap-2 mt-3">
        <?php if ($commande['statut'] === 'EN_ATTENTE' && $peutChangerStatut): ?>
          <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/statut" class="m-0">
            <input type="hidden" name="statut" value="VALIDEE">
            <button type="submit" class="btn btn-sm btn-primary">Valider la commande</button>
          </form>
        <?php endif; ?>

        <?php if ($commande['statut'] === 'VALIDEE' && $peutChangerStatut): ?>
          <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/statut" class="m-0">
            <input type="hidden" name="statut" value="LIVREE">
            <button type="submit" class="btn btn-sm btn-success">Marquer livrée</button>
          </form>
        <?php endif; ?>

        <?php if (in_array($commande['statut'], ['EN_ATTENTE', 'VALIDEE'], true) && $peutAnnuler): ?>
          <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/statut" class="m-0" onsubmit="return confirm('Confirmer l\'annulation de cette commande ?');">
            <input type="hidden" name="statut" value="ANNULEE">
            <button type="submit" class="btn btn-sm btn-outline-danger">Annuler la commande</button>
          </form>
        <?php endif; ?>

        <?php if ($peutSupprimer): ?>
          <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/supprimer" class="m-0" onsubmit="return confirm('Placer cette commande dans la corbeille ?');">
            <button type="submit" class="btn btn-sm btn-outline-danger">Supprimer</button>
          </form>
        <?php endif; ?>

        <?php if (class_exists('AuthService') && AuthService::estAdmin()): ?>
          <form method="post" action="/commandes/<?= (int)$commande['id'] ?>/supprimer-definitivement" class="m-0" onsubmit="return confirm('Supprimer définitivement cette commande et ses lignes ? Action irréversible.');">
            <button type="submit" class="btn btn-sm btn-danger">Supprimer définitivement</button>
          </form>
        <?php endif; ?>
      </div>
    <?php endif; ?>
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

<script>
// Désactive le bouton d'envoi sur chaque formulaire pour éviter le double envoi
document.querySelectorAll('form').forEach((f) => {
  f.addEventListener('submit', (e) => {
    if (e.defaultPrevented) return;
    const b = f.querySelector('button[type="submit"]');
    if (b) b.disabled = true;
  });
});
</script>

<?php require __DIR__ . '/../partials/footer.php'; ?>
